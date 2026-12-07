<?php

declare(strict_types=1);

use Livewire\Livewire;
use VmEngine\WebMS\Models\CmsDownload;
use VmEngine\WebMS\Models\CmsDownloadFile;
use VmEngine\WebMS\Models\WebmsFile;

beforeEach(function () {
    $this->user = webmsUser(['download.category', 'download.file']);

    $this->download = CmsDownload::factory()->create([
        'title' => 'Test Download',
        'slug' => 'test-download',
    ]);
});

describe('Model Factory', function () {
    it('can create a download file using factory', function () {
        $file = CmsDownloadFile::factory()->create([
            'download_id' => $this->download->id,
            'title' => 'Manual PDF',
            'description' => 'The user manual',
        ]);

        expect($file->title)->toBe('Manual PDF')
            ->and($file->download_id)->toBe($this->download->id);

        $this->assertDatabaseHas('webms_download_files', ['title' => 'Manual PDF']);
    });

    it('has a delete token', function () {
        $file = CmsDownloadFile::factory()->create(['download_id' => $this->download->id]);

        expect($file->delete_token)->toBeString()->not->toBeEmpty();
    });
});

describe('Create Download File', function () {
    it('can add a file to a download via Livewire component', function () {
        $fmFile = WebmsFile::create([
            'disk' => 'public',
            'path' => 'fm/public/manual.pdf',
            'filename' => 'manual.pdf',
            'original_name' => 'manual.pdf',
            'extension' => 'pdf',
            'mime_type' => 'application/pdf',
            'size' => 2048,
            'created_by' => $this->user->id,
        ]);

        Livewire::actingAs($this->user)
            ->test('webms::admin.download-file-manager', ['downloadId' => $this->download->id])
            ->set('newFileUrl', '/storage/fm/public/manual.pdf')
            ->set('newFileId', $fmFile->id)
            ->set('newFileTitle', 'User Manual')
            ->set('newFileDescription', 'PDF manual')
            ->call('addFile')
            ->assertDispatched('ui-notify');

        $this->assertDatabaseHas('webms_download_files', [
            'download_id' => $this->download->id,
            'file_id' => $fmFile->id,
            'title' => 'User Manual',
        ]);
    });
});

describe('Delete Download File', function () {
    it('can delete a download file via Livewire component', function () {
        $file = CmsDownloadFile::factory()->create([
            'download_id' => $this->download->id,
            'title' => 'To Delete',
        ]);

        Livewire::actingAs($this->user)
            ->test('webms::admin.download-file-manager', ['downloadId' => $this->download->id])
            ->call('deleteFile', $file->delete_token)
            ->assertDispatched('ui-notify');

        $this->assertDatabaseMissing('webms_download_files', ['id' => $file->id]);
    });
});

describe('ACL', function () {
    it('denies access to download file manager without permission', function () {
        $noPermUser = webmsUser();

        $this->actingAs($noPermUser)
            ->get(route('webms.admin.download.files', ['downloadId' => $this->download->id]))
            ->assertForbidden();
    });
});
