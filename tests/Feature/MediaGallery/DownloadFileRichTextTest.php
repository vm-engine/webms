<?php

declare(strict_types=1);

use VmEngine\WebMS\Models\CmsDownload;
use VmEngine\WebMS\Models\CmsDownloadFile;
use VmEngine\WebMS\Models\CmsMediaGallery;
use VmEngine\WebMS\Models\CmsMediaGalleryImage;
use VmEngine\WebMS\Services\CmsDownloadService;
use VmEngine\WebMS\Support\CmsUrl;

require_once __DIR__.'/helpers.php';

it('purifies the description on update and on add', function () {
    $file = CmsDownloadFile::factory()->create();
    $service = app(CmsDownloadService::class);

    $service->updateFile($file, ['description' => '<p>Ok</p><script>alert(1)</script>']);
    expect($file->fresh()->description)->toBe('<p>Ok</p>');

    $added = $service->addFileToDownload($file->download_id, ['file_id' => mgImageFile()->id, 'description' => '<b onclick="x()">Hi</b>']);
    expect($added->description)->toContain('Hi')->not->toContain('onclick');
});

it('purifies translated descriptions', function () {
    expect((new CmsDownloadFile)->translatableHtmlFields())->toBe(['description']);
});

it('renders the description as html with galleries on the download page', function () {
    $download = CmsDownload::factory()->create(['config' => ['media_gallery' => true]]);
    $fm = mgImageFile('d.jpg');
    $file = CmsDownloadFile::factory()->create(['download_id' => $download->id, 'file_id' => $fm->id, 'description' => '<p><strong>Bold</strong></p><p>[gallery:g]</p>']);
    $gallery = CmsMediaGallery::factory()->grid()->create(['owner_type' => $file->getMorphClass(), 'owner_id' => $file->id, 'key' => 'g']);
    CmsMediaGalleryImage::factory()->create(['gallery_id' => $gallery->id, 'file_id' => $fm->id, 'caption' => 'File gallery']);

    $this->get(CmsUrl::to($download))
        ->assertOk()
        ->assertSee('<strong>Bold</strong>', false)
        ->assertSee('File gallery');
});
