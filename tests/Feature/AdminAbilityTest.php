<?php

declare(strict_types=1);

use Livewire\Features\SupportLockedProperties\CannotUpdateLockedPropertyException;
use Livewire\Livewire;
use VmEngine\WebMS\Models\CmsArticle;
use VmEngine\WebMS\Models\CmsMenu;
use VmEngine\WebMS\Models\CmsMenuItem;
use VmEngine\WebMS\Models\CmsPage;
use VmEngine\WebMS\Models\CmsSection;
use VmEngine\WebMS\Models\CmsTag;

/**
 * The page hides the buttons, but Livewire actions can be called directly: each one checks for itself.
 */
function webmsReader(string $module, array $extra = [])
{
    return webmsUser([], ["webms.{$module}.read", ...$extra]);
}

it('forbids a read-only user from creating, updating and deleting tags', function () {
    $tag = CmsTag::factory()->create(['name' => 'Old', 'slug' => 'old']);
    $component = fn () => Livewire::actingAs(webmsReader('tag'))->test('webms::admin.tag-list');

    $component()->set('form.name', 'New')->set('form.slug', 'new')->call('save')->assertForbidden();
    $component()->call('loadTag', $tag->id)->set('form.name', 'Changed')->call('save')->assertForbidden();
    $component()->call('delete', $tag->delete_token)->assertForbidden();

    expect(CmsTag::pluck('name')->all())->toBe(['Old']);
});

it('forbids a read-only user from creating, updating and deleting menus', function () {
    $menu = CmsMenu::factory()->create(['name' => 'Old']);
    $component = fn () => Livewire::actingAs(webmsReader('menu'))->test('webms::admin.menu-list');

    $component()->set('form.name', 'New')->set('form.position', 'footer')->call('save')->assertForbidden();
    $component()->call('loadMenu', $menu->id)->set('form.name', 'Changed')->call('save')->assertForbidden();
    $component()->call('delete', $menu->delete_token)->assertForbidden();

    expect(CmsMenu::pluck('name')->all())->toBe(['Old']);
});

it('forbids menu item changes without the menu update ability', function () {
    $menu = CmsMenu::factory()->create();
    $item = CmsMenuItem::factory()->create(['menu_id' => $menu->id, 'label' => 'Old', 'target_type' => 'url']);
    $component = fn () => Livewire::actingAs(webmsReader('menu'))->test('webms::admin.menu-item-manager', ['menuId' => $menu->id]);

    $component()->set('newLabel', 'New')->call('addItem')->assertForbidden();
    $component()->call('startEdit', $item->id)->set('editLabel', 'Changed')->call('saveEdit')->assertForbidden();
    $component()->call('deleteItem', $item->delete_token)->assertForbidden();
    $component()->call('updateOrder', [$item->id])->assertForbidden();

    expect(CmsMenuItem::pluck('label')->all())->toBe(['Old']);
});

it('forbids creating without the create ability', function (string $component, string $module, string $table, array $state) {
    Livewire::actingAs(webmsUser([], ["webms.{$module}.update"]))
        ->test($component)
        ->set($state)
        ->call('save')
        ->assertForbidden();

    $this->assertDatabaseCount($table, 0);
})->with([
    'section' => ['webms::admin.section-form', 'article.section', 'webms_sections', ['form.title' => 'News', 'form.slug' => 'news']],
    'album' => ['webms::admin.album-form', 'gallery.album', 'webms_albums', ['form.title' => 'Album', 'form.slug' => 'album']],
    'download' => ['webms::admin.download-form', 'download.category', 'webms_downloads', ['form.title' => 'Files', 'form.slug' => 'files']],
    'root page' => ['webms::admin.page-form', 'page', 'webms_pages', ['form.title' => 'About', 'form.slug' => 'about']],
]);

it('does not let the browser grant itself custom variable management', function () {
    Livewire::actingAs(webmsUser())
        ->test('webms::admin.custom-var-manager')
        ->set('canManageSchema', true);
})->throws(CannotUpdateLockedPropertyException::class);

describe('publish ability', function () {
    it('keeps a page out of publication without it', function (string $status) {
        $page = CmsPage::factory()->create(['title' => 'About', 'slug' => 'about', 'status' => 'draft']);

        Livewire::actingAs(webmsUser(['page']))
            ->test('webms::admin.page-form', ['id' => $page->id])
            ->set('form.status', $status)
            ->call('save')
            ->assertHasErrors('form.status');

        expect($page->fresh()->status)->toBe('draft');
    })->with(['published', 'scheduled']);

    it('keeps an article out of publication without it', function () {
        $section = CmsSection::factory()->create();

        Livewire::actingAs(webmsUser(['article']))
            ->test('webms::admin.article-form', ['sectionId' => $section->id])
            ->set('form.title', 'News')
            ->set('form.slug', 'news')
            ->set('form.status', 'published')
            ->call('save')
            ->assertHasErrors('form.status');

        expect(CmsArticle::count())->toBe(0);
    });

    it('lets a user without it edit a published article but not move its dates', function () {
        $article = CmsArticle::factory()->create(['status' => 'published', 'published_at' => '2026-01-02 03:04:00']);

        Livewire::actingAs(webmsUser(['article']))
            ->test('webms::admin.article-form', ['sectionId' => $article->section_id, 'id' => $article->id])
            ->set('form.title', 'Corrected')
            ->set('form.published_at', '2027-01-01 00:00')
            ->set('form.expires_at', '2027-02-01 00:00')
            ->call('save')
            ->assertHasNoErrors();

        $article->refresh();
        expect($article->title)->toBe('Corrected')
            ->and($article->published_at->format('Y-m-d H:i'))->toBe('2026-01-02 03:04')
            ->and($article->expires_at)->toBeNull();
    });

    it('publishes with it', function () {
        $page = CmsPage::factory()->create(['title' => 'About', 'slug' => 'about', 'status' => 'draft']);

        Livewire::actingAs(webmsUser(['page'], ['webms.page.publish.update']))
            ->test('webms::admin.page-form', ['id' => $page->id])
            ->set('form.status', 'published')
            ->call('save')
            ->assertHasNoErrors();

        expect($page->fresh()->status)->toBe('published');
    });
});
