<?php

declare(strict_types=1);

use Livewire\Livewire;
use VmEngine\WebMS\Models\CmsMenu;
use VmEngine\WebMS\Models\CmsMenuItem;
use VmEngine\WebMS\Models\CmsTag;

beforeEach(fn () => app()->setLocale('id'));

it('drops the actions column for a user who has no row action', function () {
    CmsTag::factory()->create();
    $reader = webmsUser([], ['webms.tag.read']);

    Livewire::actingAs($reader)->test('webms::admin.tag-list')->assertDontSeeText('Aksi');
    Livewire::actingAs(webmsUser(['tag']))->test('webms::admin.tag-list')->assertSeeText('Aksi');
});

it('makes menu items sortable at every level', function () {
    $menu = CmsMenu::factory()->create();
    $parent = CmsMenuItem::factory()->create(['menu_id' => $menu->id]);
    $child = CmsMenuItem::factory()->create(['menu_id' => $menu->id, 'parent_id' => $parent->id]);
    CmsMenuItem::factory()->create(['menu_id' => $menu->id, 'parent_id' => $child->id]);

    $html = Livewire::actingAs(webmsUser(['menu']))->test('webms::admin.menu-item-manager', ['menuId' => $menu->id])->html();

    // One sortable list and one handle per level.
    expect(substr_count($html, 'x-data="cmsSortableMenuItems()"'))->toBe(3)
        ->and(substr_count($html, 'drag-handle cursor-grab'))->toBe(3);
});
