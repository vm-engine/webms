<?php

declare(strict_types=1);

use Livewire\Livewire;
use VmEngine\WebMS\Models\CmsDownload;
use VmEngine\WebMS\Models\CmsPage;
use VmEngine\WebMS\Models\CmsSection;

require_once __DIR__.'/helpers.php';

it('lets a dev enable media galleries on a root page, section and download', function (string $component, Closure $make) {
    $container = $make();

    Livewire::actingAs(mgDev())
        ->test($component, ['id' => $container->id])
        ->assertSee(__('webms::labels.media_gallery_enable'))
        ->set('form.mediaGallery', true)
        ->call('save')
        ->assertHasNoErrors();

    expect($container->fresh()->config['media_gallery'])->toBeTrue();
})->with([
    'root page' => ['webms::admin.page-form', fn () => CmsPage::factory()->create()],
    'section' => ['webms::admin.section-form', fn () => CmsSection::factory()->create()],
    'download' => ['webms::admin.download-form', fn () => CmsDownload::factory()->create()],
]);

it('ignores a tampered flag from a non-dev and keeps the stored value', function () {
    $section = CmsSection::factory()->create(['config' => ['media_gallery' => true]]);

    Livewire::actingAs(mgAdmin())
        ->test('webms::admin.section-form', ['id' => $section->id])
        ->assertDontSee(__('webms::labels.media_gallery_enable'))
        ->set('form.mediaGallery', false)
        ->call('save')
        ->assertHasNoErrors();

    expect($section->fresh()->config['media_gallery'])->toBeTrue();
});

it('does not offer the toggle on a child page', function () {
    $root = CmsPage::factory()->create();
    $child = CmsPage::factory()->create(['parent_id' => $root->id]);

    Livewire::actingAs(mgDev())
        ->test('webms::admin.page-form', ['id' => $child->id])
        ->assertDontSee(__('webms::labels.media_gallery_enable'));
});
