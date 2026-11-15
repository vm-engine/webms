<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use VmEngine\WebMS\Http\Controllers\EditorUploadController;

// Loaded inside the admin group: prefix webms.admin.prefix, names "webms.admin.",
// middleware webms.admin.middleware + the webms.admin.ability gate.
Route::group([], function () {

    Route::get('/', fn () => redirect()->route('webms.admin.page.index'))->name('index');

    // Jodit uploads when vm-engine/file-manager is not enabled
    Route::post('/editor/upload', EditorUploadController::class)->name('editor.upload');

    // Pages
    Route::livewire('/page', 'webms::admin.page-list')->name('page.index')
        ->middleware('webms.can:webms.page.read');
    Route::livewire('/page/form/{id?}', 'webms::admin.page-form')->name('page.form')
        ->middleware('webms.can:webms.page.create,webms.page.update');

    // Page Builder
    Route::livewire('/builder', 'webms::admin.builder-page-list')->name('builder.index')
        ->middleware('webms.can:webms.builder.read');
    Route::livewire('/builder/form/{id?}', 'webms::admin.builder-page-form')->name('builder.form')
        ->middleware('webms.can:webms.builder.create,webms.builder.update');
    Route::livewire('/builder/{id}/editor', 'webms::admin.builder-editor')->name('builder.editor')
        ->middleware('webms.can:webms.builder.update');
    Route::livewire('/builder/{id}/canvas', 'webms::admin.builder-canvas')->name('builder.canvas')
        ->middleware('webms.can:webms.builder.update');

    // Sections
    Route::livewire('/section', 'webms::admin.section-list')->name('section.index')
        ->middleware('webms.can:webms.article.section.read');
    Route::livewire('/section/form/{id?}', 'webms::admin.section-form')->name('section.form')
        ->middleware('webms.can:webms.article.section.create,webms.article.section.update');

    // Categories (always section-scoped)
    Route::livewire('/section/{sectionId}/category', 'webms::admin.category-list')->name('category.index')
        ->middleware('webms.can:webms.article.category.read');
    Route::livewire('/section/{sectionId}/category/form', 'webms::admin.category-form')->name('category.form')
        ->middleware('webms.can:webms.article.category.create,webms.article.category.update');
    Route::livewire('/section/{sectionId}/category/{id}/form', 'webms::admin.category-form')->name('category.edit')
        ->middleware('webms.can:webms.article.category.create,webms.article.category.update');

    // Articles - global list (for nav menu, overview)
    Route::livewire('/article', 'webms::admin.article-list')->name('article.index')
        ->middleware('webms.can:webms.article.read');
    // Articles - section-scoped (for create/edit and section-level list)
    Route::livewire('/section/{sectionId}/article', 'webms::admin.article-list')->name('section.article.index')
        ->middleware('webms.can:webms.article.read');
    Route::livewire('/section/{sectionId}/article/form', 'webms::admin.article-form')->name('section.article.form')
        ->middleware('webms.can:webms.article.create,webms.article.update');
    Route::livewire('/section/{sectionId}/article/{id}/form', 'webms::admin.article-form')->name('section.article.edit')
        ->middleware('webms.can:webms.article.create,webms.article.update');

    // Albums
    Route::livewire('/album', 'webms::admin.album-list')->name('album.index')
        ->middleware('webms.can:webms.gallery.album.read,webms.gallery.banner.read');
    Route::livewire('/album/form/{id?}', 'webms::admin.album-form')->name('album.form')
        ->middleware('webms.can:webms.gallery.album.create,webms.gallery.album.update,webms.gallery.banner.create,webms.gallery.banner.update');
    Route::livewire('/album/{albumId}/images', 'webms::admin.album-image-manager')->name('album.images')
        ->middleware('webms.can:webms.gallery.image.read,webms.gallery.image.update');
    Route::livewire('/album/{albumId}/image/{id}/form', 'webms::admin.album-image-form')->name('album.image.form')
        ->middleware('webms.can:webms.gallery.image.update');

    // Downloads
    Route::livewire('/download', 'webms::admin.download-list')->name('download.index')
        ->middleware('webms.can:webms.download.category.read');
    Route::livewire('/download/form/{id?}', 'webms::admin.download-form')->name('download.form')
        ->middleware('webms.can:webms.download.category.create,webms.download.category.update');
    Route::livewire('/download/{downloadId}/files', 'webms::admin.download-file-manager')->name('download.files')
        ->middleware('webms.can:webms.download.file.read,webms.download.file.update');
    Route::livewire('/download/{downloadId}/file/{id}/form', 'webms::admin.download-file-form')->name('download.file.form')
        ->middleware('webms.can:webms.download.file.update');

    // Menus
    Route::livewire('/menu', 'webms::admin.menu-list')->name('menu.index')
        ->middleware('webms.can:webms.menu.read');
    Route::livewire('/menu/{menuId}/items', 'webms::admin.menu-item-manager')->name('menu.items')
        ->middleware('webms.can:webms.menu.update');

    // Tags
    Route::livewire('/tag', 'webms::admin.tag-list')->name('tag.index')
        ->middleware('webms.can:webms.tag.read');
    Route::livewire('/search-terms', 'webms::admin.search-term-list')->name('search-term.index')
        ->middleware('webms.can:webms.search_term.read');

    // Analytics (Google Analytics + Search Console)
    Route::livewire('/analytics', 'webms::admin.analytics')->name('analytics')
        ->middleware('webms.can:webms.analytics.read');

    // Settings
    Route::livewire('/settings', 'webms::admin.settings')->name('settings')
        ->middleware('webms.can:webms.settings.read');
});
