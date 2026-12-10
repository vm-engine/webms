<?php

declare(strict_types=1);

use Livewire\Livewire;
use VmEngine\WebMS\Models\CmsAlbum;
use VmEngine\WebMS\Models\CmsArticle;
use VmEngine\WebMS\Models\CmsCategory;
use VmEngine\WebMS\Models\CmsDownload;
use VmEngine\WebMS\Models\CmsPage;
use VmEngine\WebMS\Models\CmsSection;
use VmEngine\WebMS\Services\CmsSitemapService;

beforeEach(function () {
    config(['webms.multi_language' => false]);
});

function robotsPage(string $slug, array $config = []): CmsPage
{
    return CmsPage::factory()->create(['slug' => $slug, 'full_slug' => $slug, 'status' => 'published', 'published_at' => now()->subHour(), 'config' => $config]);
}

it('combines the directives of content and what contains it', function () {
    $section = CmsSection::factory()->create(['config' => ['noindex' => true]]);
    $category = CmsCategory::factory()->create(['section_id' => $section->id, 'config' => ['nofollow' => true]]);
    $article = CmsArticle::factory()->create(['section_id' => $section->id, 'category_id' => $category->id, 'config' => null]);

    expect($section->robotsDirectives())->toBe(['noindex'])
        ->and($category->robotsDirectives())->toBe(['noindex', 'nofollow'])
        ->and($article->robotsDirectives())->toBe(['noindex', 'nofollow'])
        ->and(CmsAlbum::factory()->create()->robotsDirectives())->toBe([]);
});

it('sends X-Robots-Tag only for content that asks for it', function () {
    robotsPage('plain');
    robotsPage('hidden', ['noindex' => true]);
    robotsPage('both', ['noindex' => true, 'nofollow' => true]);

    $this->get('/plain')->assertOk()->assertHeaderMissing('X-Robots-Tag');
    $this->get('/hidden')->assertOk()->assertHeader('X-Robots-Tag', 'noindex');
    $this->get('/both')->assertOk()->assertHeader('X-Robots-Tag', 'noindex, nofollow');
});

it('leaves noindex content out of the sitemap', function () {
    robotsPage('shown', ['nofollow' => true]);
    robotsPage('hidden-page', ['noindex' => true]);
    $section = CmsSection::factory()->create(['slug' => 'hidden-section', 'status' => 'published', 'config' => ['noindex' => true]]);
    CmsArticle::factory()->create(['section_id' => $section->id, 'slug' => 'hidden-article', 'status' => 'published', 'published_at' => now()->subHour()]);

    $xml = app(CmsSitemapService::class)->generate();

    expect($xml)->toContain('/shown</loc>')
        ->not->toContain('hidden-page')
        ->not->toContain('hidden-section');
});

require_once __DIR__.'/MediaGallery/helpers.php';

it('saves the switches from each admin form', function (string $model, string $form, string $param) {
    $record = $model::factory()->create();

    Livewire::actingAs(mgDev())
        ->test($form, array_filter([$param => $record->id, 'sectionId' => $record->section_id]))
        ->assertSet('form.noindex', false)
        ->set(['form.noindex' => true, 'form.nofollow' => true])
        ->call('save')
        ->assertHasNoErrors();

    expect($record->fresh()->robotsDirectives())->toContain('noindex', 'nofollow');
})->with([
    'page' => [CmsPage::class, 'webms::admin.page-form', 'id'],
    'section' => [CmsSection::class, 'webms::admin.section-form', 'id'],
    'category' => [CmsCategory::class, 'webms::admin.category-form', 'id'],
    'article' => [CmsArticle::class, 'webms::admin.article-form', 'id'],
    'album' => [CmsAlbum::class, 'webms::admin.album-form', 'id'],
    'download' => [CmsDownload::class, 'webms::admin.download-form', 'id'],
]);
