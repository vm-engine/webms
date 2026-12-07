<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Gate;
use Livewire\Livewire;
use VmEngine\FileManager\Models\FmFile;
use VmEngine\WebMS\Models\CmsAlbum;
use VmEngine\WebMS\Models\CmsDownload;
use VmEngine\WebMS\Models\CmsMenu;
use VmEngine\WebMS\Models\CmsMenuItem;
use VmEngine\WebMS\Models\CmsPage;
use VmEngine\WebMS\Models\CmsSection;
use VmEngine\WebMS\Models\WebmsFile;

describe('custom view and layout names', function () {
    it('are ignored from an editor, who also cannot wipe the stored ones', function () {
        $page = CmsPage::factory()->create(['custom_view' => 'theme::page', 'custom_layout' => null]);

        Livewire::actingAs(webmsUser(['page']))->test('webms::admin.page-form', ['id' => $page->id])
            ->set('form.custom_view', 'errors::500')
            ->set('form.custom_layout', 'errors::layout')
            ->call('save')
            ->assertHasNoErrors();

        expect($page->fresh()->only('custom_view', 'custom_layout'))->toBe(['custom_view' => 'theme::page', 'custom_layout' => null]);
    });

    it('are ignored when an editor creates content', function () {
        Livewire::actingAs(webmsUser(['article.section']))->test('webms::admin.section-form')
            ->set('form.title', 'News')
            ->set('form.slug', 'news')
            ->set('form.custom_view', 'errors::500')
            ->set('form.custom_article_view', 'errors::500')
            ->call('save')
            ->assertHasNoErrors();

        expect(CmsSection::firstWhere('slug', 'news')->only('custom_view', 'custom_article_view'))
            ->toBe(['custom_view' => null, 'custom_article_view' => null]);
    });

    it('are saved for a developer', function () {
        $page = CmsPage::factory()->create();

        Livewire::actingAs(webmsUser(['page'], ['webms.access.bypass']))->test('webms::admin.page-form', ['id' => $page->id])
            ->set('form.custom_view', 'theme::page')
            ->call('save');

        expect($page->fresh()->custom_view)->toBe('theme::page');
    });

    it('are neither shown nor saved on menu items for an editor', function () {
        $menu = CmsMenu::factory()->create();
        $item = CmsMenuItem::factory()->create([
            'menu_id' => $menu->id, 'target_type' => 'download_list', 'target_id' => null, 'custom_view' => 'theme::downloads',
        ]);

        Livewire::actingAs(webmsUser(['menu']))->test('webms::admin.menu-item-manager', ['menuId' => $menu->id])
            ->call('startEdit', $item->id)
            ->assertDontSeeHtml('wire:model="editCustomView"')
            ->set('editCustomView', 'errors::500')
            ->call('saveEdit')
            ->assertHasNoErrors();

        expect($item->fresh()->custom_view)->toBe('theme::downloads');
    });
});

describe('picked files', function () {
    it('cannot be another user\'s file', function (string $component, string $parameter, string $owner, array $modules, string $action, string $url) {
        $theirs = WebmsFile::factory()->create(['created_by' => webmsUser()->id]);

        Livewire::actingAs(webmsUser($modules))->test($component, [$parameter => $owner::factory()->create()->id])
            ->set($url, '/x.jpg')
            ->set('newFileId', $theirs->id)
            ->call($action)
            ->assertHasErrors('newFileId');
    })->with([
        'album image' => ['webms::admin.album-image-manager', 'albumId', CmsAlbum::class, ['gallery.album', 'gallery.image'], 'addImage', 'newImageUrl'],
        'download file' => ['webms::admin.download-file-manager', 'downloadId', CmsDownload::class, ['download.category', 'download.file'], 'addFile', 'newFileUrl'],
    ]);

    it('from the file manager need read access to its folder', function () {
        config(['webms.file_manager' => true]);
        $fm = FmFile::create([
            'disk' => 'public', 'folder_path' => 'fm/public', 'relative_path' => 'a.jpg', 'filename' => 'a.jpg',
            'original_name' => 'a.jpg', 'extension' => 'jpg', 'mime_type' => 'image/jpeg', 'size' => 1,
        ]);
        Gate::define('fm.read', fn () => false);

        Livewire::actingAs(webmsUser())->test('webms::file-field', ['record' => true, 'pickerKey' => 'album-add'])
            ->dispatch('fm:file-selected', url: '/x.jpg', path: 'x.jpg', fileId: $fm->id, key: 'album-add')
            ->assertForbidden();

        expect(WebmsFile::count())->toBe(0);
    })->skip(! fileManagerInstalled(), 'vm-engine/file-manager is not installed');
});
