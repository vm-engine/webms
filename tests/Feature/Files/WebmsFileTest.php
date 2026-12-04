<?php

declare(strict_types=1);

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use VmEngine\FileManager\Models\FmFile;
use VmEngine\WebMS\Files\WebmsFileStore;
use VmEngine\WebMS\Models\CmsAlbum;
use VmEngine\WebMS\Models\CmsAlbumImage;
use VmEngine\WebMS\WebMS;

beforeEach(fn () => Storage::fake('public'));

it('stores an upload and exposes the file api', function () {
    $user = webmsUser();
    $this->actingAs($user);

    $file = app(WebmsFileStore::class)->fromUpload(UploadedFile::fake()->image('Hero Shot.jpg', 400, 300));

    expect($file->source)->toBe('upload')
        ->and($file->original_name)->toBe('Hero Shot.jpg')
        ->and($file->mime_type)->toBe('image/jpeg')
        ->and($file->created_by)->toBe($user->id)
        ->and($file->isImage())->toBeTrue()
        ->and($file->getStoragePath())->toStartWith('webms/uploads/'.now()->format('Y/m').'/')
        ->and($file->getUrl())->toStartWith('/storage/webms/uploads/')
        ->and($file->getThumbnailUrl())->toBe($file->getUrl())
        ->and($file->getHumanSize())->toEndWith('KB');

    Storage::disk('public')->assertExists($file->getStoragePath());
});

it('rejects uploads outside the configured extensions and size', function (UploadedFile $upload) {
    config()->set('webms.uploads.max_kb', 10);

    app(WebmsFileStore::class)->fromUpload($upload);
})->with([
    'extension' => fn () => UploadedFile::fake()->create('evil.php', 1),
    'size' => fn () => UploadedFile::fake()->create('big.pdf', 50, 'application/pdf'),
])->throws(ValidationException::class);

it('records a file-manager pick without copying the bytes', function () {
    Storage::disk('public')->put('fm/public/report.pdf', 'pdf');
    $fm = FmFile::create([
        'disk' => 'public', 'folder_path' => 'fm/public', 'relative_path' => 'report.pdf',
        'filename' => 'report.pdf', 'original_name' => 'Report.pdf', 'extension' => 'pdf',
        'mime_type' => 'application/pdf', 'size' => 3,
    ]);

    $file = app(WebmsFileStore::class)->fromFileManager($fm->id);

    expect($file->source)->toBe('file-manager')
        ->and($file->source_id)->toBe($fm->id)
        ->and($file->getStoragePath())->toBe('fm/public/report.pdf')
        ->and($file->getUrl())->toBe('/storage/fm/public/report.pdf')
        ->and($file->isImage())->toBeFalse()
        ->and(Storage::disk('public')->allFiles())->toBe(['fm/public/report.pdf']);
})->skip(! fileManagerInstalled(), 'vm-engine/file-manager is not installed');

it('refuses file-manager picks when file-manager is disabled', function () {
    config()->set('webms.file_manager', false);

    app(WebmsFileStore::class)->fromFileManager(1);
})->throws(LogicException::class);

it('resolves whether file-manager is enabled', function () {
    expect(WebMS::fileManagerEnabled())->toBeTrue();

    config()->set('webms.file_manager', false);
    expect(WebMS::fileManagerEnabled())->toBeFalse();
})->skip(! fileManagerInstalled(), 'vm-engine/file-manager is not installed');

it('nulls referencing file ids when a file record is deleted', function () {
    $file = app(WebmsFileStore::class)->fromUpload(UploadedFile::fake()->image('a.jpg'));
    $image = CmsAlbumImage::create(['album_id' => CmsAlbum::factory()->create()->id, 'file_id' => $file->id]);

    $file->delete();

    expect($image->fresh()->file_id)->toBeNull();
});
