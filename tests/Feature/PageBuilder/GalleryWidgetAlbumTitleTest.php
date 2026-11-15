<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;
use VmEngine\WebMS\Models\CmsAlbum;
use VmEngine\WebMS\Models\CmsAlbumImage;
use VmEngine\WebMS\Models\WebmsFile;
use VmEngine\WebMS\Support\CmsWidgetRegistry;

beforeEach(function () {
    $album = CmsAlbum::factory()->create(['title' => 'Summer Trip', 'slug' => 'trip', 'type' => 'normal', 'status' => 'active']);
    $file = WebmsFile::factory()->create();
    CmsAlbumImage::factory()->create(['album_id' => $album->id, 'file_id' => $file->id]);
});

it('prints the album name above the gallery when asked', function () {
    expect(Blade::render('<x-webms::widget.gallery album="trip" :show-album-title="true" />'))
        ->toMatch('/<h2 class="webms-widget__heading">\s*<a [^>]*class="webms-widget__heading-link">Summer Trip<\/a>/');
});

it('keeps embeds without the prop unchanged', function () {
    expect(Blade::render('<x-webms::widget.gallery album="trip" />'))->not->toContain('Summer Trip');
});

it('shows the album name by default in the page builder, with the image title switch labelled as such', function () {
    $registry = app(CmsWidgetRegistry::class);

    expect($registry->sanitizeProps('gallery', [])['showAlbumTitle'])->toBeTrue()
        ->and($registry->get('gallery')['props']['showAlbumTitle']['label'])->toBe('webms::builder.prop_show_album_title')
        ->and($registry->get('gallery')['props']['showTitle']['label'])->toBe('webms::builder.prop_show_image_titles')
        ->and($registry->renderSafely('gallery', ['album' => 'trip']))->toContain('Summer Trip');
});
