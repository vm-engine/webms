<?php

declare(strict_types=1);

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use VmEngine\WebMS\Models\CmsCategory;
use VmEngine\WebMS\Models\CmsPage;

beforeEach(fn () => app()->setLocale('id'));

it('shows developer options only to developers', function () {
    $editor = webmsUser(['page']);

    Livewire::actingAs($editor)->test('webms::admin.page-form')
        ->assertDontSeeText('Rendering Kustom')
        ->assertDontSeeText('Variabel teks');

    Livewire::actingAs(webmsDevUser())->test('webms::admin.page-form')
        ->assertSeeText('Rendering Kustom');
});

it('keeps custom variables visible to editors when the page has some', function () {
    $page = CmsPage::factory()->create(['config' => ['custom_var' => [['key' => 'k', 'label' => 'Warna', 'value' => 'biru', 'editable' => true]]]]);

    Livewire::actingAs(webmsUser(['page']))->test('webms::admin.page-form', ['id' => $page->id])
        ->assertSeeText('Variabel teks');
});

it('describes the parent field by what it will do', function () {
    $user = webmsUser(['page']);
    $parent = CmsPage::factory()->create();

    Livewire::actingAs($user)->test('webms::admin.page-form')
        ->assertDontSeeText(__('webms::labels.parent_locked'))
        ->assertSeeText(__('webms::labels.parent_root_hint'));

    Livewire::actingAs($user)->withQueryParams(['parentId' => $parent->id])->test('webms::admin.page-form')
        ->assertSeeText(__('webms::labels.parent_locked'));

    Livewire::actingAs($user)->test('webms::admin.page-form', ['id' => $parent->id])
        ->assertSeeText(__('webms::labels.parent_hint'));
});

it('labels leaving a form "Batal"', function () {
    Livewire::actingAs(webmsUser(['page']))->test('webms::admin.page-form')
        ->assertSeeText('Batal')
        ->assertDontSeeText('Kembali');
});

it('explains what the category inherit switch does', function () {
    $category = CmsCategory::factory()->create();

    Livewire::actingAs(webmsUser(['article.category']))
        ->test('webms::admin.category-form', ['sectionId' => $category->section_id, 'id' => $category->id])
        ->assertSeeText(__('webms::labels.inherit_config_help'));
});

it('asks for an image in plain words when another file is uploaded', function () {
    Storage::fake('public');
    config(['webms.file_manager' => false]);

    Livewire::actingAs(webmsSuperUser())
        ->test('webms::file-field', ['accept' => 'image/*'])
        ->set('upload', UploadedFile::fake()->create('virus.exe', 10))
        ->assertSee('Pilih gambar (JPG, PNG, GIF, WebP).');
});
