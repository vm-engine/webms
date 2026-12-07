<?php

declare(strict_types=1);

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use VmEngine\FileManager\Models\FmFile;
use VmEngine\WebMS\Models\WebmsFile;

beforeEach(function () {
    Storage::fake('public');
    $this->actingAs(webmsUser());
});

describe('without file-manager', function () {
    beforeEach(fn () => config(['webms.file_manager' => false]));

    it('renders a native upload input', function () {
        Livewire::test('webms::file-field', ['label' => 'Cover'])
            ->assertSee('Cover')
            ->assertSeeHtml('type="file"')
            ->assertDontSeeHtml('filemanager');
    });

    it('stores an upload and sets the value to its url', function () {
        $component = Livewire::test('webms::file-field', ['accept' => 'image/*'])
            ->set('upload', UploadedFile::fake()->image('cover.jpg'))
            ->assertHasNoErrors();

        $file = WebmsFile::firstOrFail();

        $component->assertSet('value', $file->getUrl())
            ->assertNotDispatched('webms:file-selected');
        Storage::disk('public')->assertExists($file->path);
    });

    it('announces the file record when asked to record', function () {
        Livewire::test('webms::file-field', ['record' => true, 'pickerKey' => 'album-add'])
            ->set('upload', UploadedFile::fake()->image('a.jpg'))
            ->assertDispatched('webms:file-selected', fileId: WebmsFile::firstOrFail()->id, key: 'album-add');
    });

    it('rejects files that do not match accept or the upload rules', function () {
        config(['webms.uploads.max_kb' => 5]);

        Livewire::test('webms::file-field', ['accept' => 'image/*'])
            ->set('upload', UploadedFile::fake()->create('notes.pdf', 1, 'application/pdf'))
            ->assertHasErrors('upload')
            ->assertSet('value', '');

        Livewire::test('webms::file-field')
            ->set('upload', UploadedFile::fake()->image('huge.jpg')->size(50))
            ->assertHasErrors('upload');

        expect(WebmsFile::count())->toBe(0);
    });

    it('clears the value', function () {
        Livewire::test('webms::file-field', ['value' => '/storage/x.jpg'])
            ->call('clear')
            ->assertSet('value', '');
    });
});

describe('with file-manager', function () {
    beforeEach(fn () => config(['webms.file_manager' => true]));

    it('renders the file-manager picker instead of an upload input', function () {
        Livewire::test('webms::file-field', ['pickerKey' => 'cover'])
            ->assertSeeHtml('filemanager::file-picker')
            // file-manager's picker has its own upload input; WebMS's native one is absent
            ->assertDontSeeHtml('wire:model="upload"');
    });

    it('records a picked file-manager file and announces it', function () {
        Storage::disk('public')->put('fm/public/a.jpg', 'x');
        $fm = FmFile::create([
            'disk' => 'public', 'folder_path' => 'fm/public', 'relative_path' => 'a.jpg', 'filename' => 'a.jpg',
            'original_name' => 'a.jpg', 'extension' => 'jpg', 'mime_type' => 'image/jpeg', 'size' => 1,
        ]);

        Gate::define('fm.read', fn () => true);

        Livewire::actingAs(webmsUser())->test('webms::file-field', ['record' => true, 'pickerKey' => 'album-add'])
            ->dispatch('fm:file-selected', url: '/storage/fm/public/a.jpg', path: 'fm/public/a.jpg', fileId: $fm->id, key: 'album-add')
            ->assertDispatched('webms:file-selected', fileId: WebmsFile::where('source_id', $fm->id)->value('id'), key: 'album-add');
    });

    it('ignores picks meant for another field', function () {
        Livewire::test('webms::file-field', ['record' => true, 'pickerKey' => 'album-add'])
            ->dispatch('fm:file-selected', url: '/x.jpg', path: 'x.jpg', fileId: 1, key: 'other')
            ->assertNotDispatched('webms:file-selected');

        expect(WebmsFile::count())->toBe(0);
    });
})->skip(! fileManagerInstalled(), 'vm-engine/file-manager is not installed');
