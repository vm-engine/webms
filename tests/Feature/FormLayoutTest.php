<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;
use Livewire\Livewire;
use VmEngine\WebMS\Models\CmsAlbum;
use VmEngine\WebMS\Models\CmsArticle;
use VmEngine\WebMS\Models\CmsCategory;
use VmEngine\WebMS\Models\CmsDownload;
use VmEngine\WebMS\Models\CmsPage;
use VmEngine\WebMS\Models\CmsSection;

beforeEach(function () {
    $this->user = webmsUser(array_map(fn (array $acl): string => implode('.', $acl), [['page'], ['article'], ['article', 'section'], ['article', 'category'], ['download', 'category'], ['gallery', 'album']]), ['webms.access.bypass']);
});

it('renders every long CMS form inside the shared form layout', function (Closure $make, string $component, Closure $params) {
    Livewire::actingAs($this->user)
        ->test($component, $params($make()))
        ->assertSeeHtml('x-data="cmsForm(')
        ->assertSeeHtml('@submit.prevent="submit()"')
        ->assertSeeHtml('data-webms-form-sidebar')
        ->assertSeeHtml('data-webms-form-action-bar');
})->with([
    'page' => [fn () => CmsPage::factory()->create(), 'webms::admin.page-form', fn ($m) => ['id' => $m->id]],
    'article' => [fn () => CmsArticle::factory()->create(), 'webms::admin.article-form', fn ($m) => ['sectionId' => $m->section_id, 'id' => $m->id]],
    'section' => [fn () => CmsSection::factory()->create(), 'webms::admin.section-form', fn ($m) => ['id' => $m->id]],
    'category' => [fn () => CmsCategory::factory()->create(), 'webms::admin.category-form', fn ($m) => ['sectionId' => $m->section_id, 'id' => $m->id]],
    'download' => [fn () => CmsDownload::factory()->create(), 'webms::admin.download-form', fn ($m) => ['id' => $m->id]],
    'album' => [fn () => CmsAlbum::factory()->create(), 'webms::admin.album-form', fn ($m) => ['id' => $m->id]],
]);

it('hides the save button when the user lacks the permission', function () {
    $this->actingAs(webmsUser());

    $html = Blade::render('<x-webms::form-layout back="/back" can="webms.page.update">Body<x-slot:sidebar>Side</x-slot:sidebar></x-webms::form-layout>');

    expect($html)->toContain('Body')->toContain('Side')->toContain('href="/back"')
        ->not->toContain('type="submit"');
});

it('keeps a scheduled page publish date across re-renders', function () {
    $page = CmsPage::factory()->create(['status' => 'scheduled', 'published_at' => '2030-01-02 03:04:00']);

    Livewire::actingAs($this->user)
        ->test('webms::admin.page-form', ['id' => $page->id])
        ->set('form.sort_order', 3)
        ->assertSet('form.published_at', '2030-01-02 03:04');
});

it('defaults the publish date when a page is switched to scheduled', function () {
    $page = CmsPage::factory()->create(['status' => 'draft', 'published_at' => null]);

    Livewire::actingAs($this->user)
        ->test('webms::admin.page-form', ['id' => $page->id])
        ->set('form.status', 'scheduled')
        ->assertSet('form.published_at', now()->format('Y-m-d H:i'));
});

it('summarises validation errors at the top of the form, including fields without inline errors', function () {
    $page = CmsPage::factory()->create();

    Livewire::actingAs($this->user)
        ->test('webms::admin.page-form', ['id' => $page->id])
        ->assertDontSeeHtml('data-webms-error-summary')
        ->set('form.meta_title', str_repeat('a', 300))
        ->call('save')
        ->assertHasErrors('form.meta_title')
        ->assertSeeHtml('data-webms-error-summary')
        ->assertSee(__('webms::labels.fix_errors'));
});

it('shows inline errors for fields inside the collapsed SEO and custom rendering panels', function (Closure $make, string $component, Closure $params) {
    Livewire::actingAs($this->user)
        ->test($component, $params($make()))
        ->set('form.meta_title', str_repeat('a', 300))
        ->set('form.custom_view', str_repeat('a', 300))
        ->call('save')
        ->assertHasErrors(['form.meta_title', 'form.custom_view'])
        ->assertSeeHtml('data-flux-error')
        ->assertSee(__('validation.max.string', ['attribute' => __('webms::labels.meta_title'), 'max' => 255]))
        ->assertSee(__('validation.max.string', ['attribute' => __('webms::labels.custom_view'), 'max' => 255]));
})->with([
    'page' => [fn () => CmsPage::factory()->create(), 'webms::admin.page-form', fn ($m) => ['id' => $m->id]],
    'article' => [fn () => CmsArticle::factory()->create(), 'webms::admin.article-form', fn ($m) => ['sectionId' => $m->section_id, 'id' => $m->id]],
    'section' => [fn () => CmsSection::factory()->create(), 'webms::admin.section-form', fn ($m) => ['id' => $m->id]],
    'category' => [fn () => CmsCategory::factory()->create(), 'webms::admin.category-form', fn ($m) => ['sectionId' => $m->section_id, 'id' => $m->id]],
    'download' => [fn () => CmsDownload::factory()->create(), 'webms::admin.download-form', fn ($m) => ['id' => $m->id]],
    'album' => [fn () => CmsAlbum::factory()->create(), 'webms::admin.album-form', fn ($m) => ['id' => $m->id]],
]);
