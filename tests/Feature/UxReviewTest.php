<?php

declare(strict_types=1);

use Livewire\Livewire;
use VmEngine\WebMS\Models\CmsMenu;

beforeEach(fn () => app()->setLocale('id'));

it('names fields by their label in validation messages', function (string $component, string $field, string $label) {
    $errors = Livewire::actingAs(webmsSuperUser())->test($component)->call('save')->errors();

    expect($errors->first($field))->toContain($label);
})->with([
    'page title' => ['webms::admin.page-form', 'form.title', 'Judul'],
    'tag name' => ['webms::admin.tag-list', 'form.name', 'Nama'],
    'menu name' => ['webms::admin.menu-list', 'form.name', 'Nama'],
]);

it('names menu item fields by their label', function () {
    $errors = Livewire::actingAs(webmsSuperUser())
        ->test('webms::admin.menu-item-manager', ['menuId' => CmsMenu::factory()->create()->id])
        ->call('addItem')
        ->errors();

    expect($errors->first('newLabel'))->toContain('Label')->not->toContain('new label');
});

it('registers the public search page on migrate', function () {
    $this->assertDatabaseHas('webms_routes', ['slug' => 'search']);

    $this->get('/search')->assertOk();
});

it('says what is missing on an empty list and offers to add it', function (string $component, string $title, string $action) {
    Livewire::actingAs(webmsSuperUser())
        ->test($component)
        ->assertSeeText($title)
        ->assertSeeText($action)
        ->set('q', 'nothing')
        ->assertDontSeeText($title)
        ->assertSeeText('Tidak ada data ditemukan.');
})->with([
    'pages' => ['webms::admin.page-list', 'Belum ada halaman.', 'Tambah Halaman'],
    'sections' => ['webms::admin.section-list', 'Belum ada bagian.', 'Tambah Bagian'],
    'albums' => ['webms::admin.album-list', 'Belum ada album.', 'Tambah Album'],
    'downloads' => ['webms::admin.download-list', 'Belum ada unduhan.', 'Tambah Unduhan'],
    'menus' => ['webms::admin.menu-list', 'Belum ada menu.', 'Tambah Menu'],
    'tags' => ['webms::admin.tag-list', 'Belum ada tag.', 'Tambah Tag'],
]);
