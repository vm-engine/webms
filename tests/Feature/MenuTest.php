<?php

declare(strict_types=1);

use Livewire\Livewire;
use VmEngine\WebMS\Models\CmsMenu;
use VmEngine\WebMS\Models\CmsMenuItem;

beforeEach(function () {
    $this->user = webmsUser(['menu']);
});

describe('Model Factory', function () {
    it('can create a menu using factory', function () {
        $menu = CmsMenu::factory()->create([
            'name' => 'Main Navigation',
            'position' => 'header',
        ]);

        expect($menu->name)->toBe('Main Navigation')
            ->and($menu->position)->toBe('header');

        $this->assertDatabaseHas('webms_menus', ['position' => 'header']);
    });

    it('can create a menu item using factory', function () {
        $menu = CmsMenu::factory()->create();
        $item = CmsMenuItem::factory()->create([
            'menu_id' => $menu->id,
            'label' => 'Home',
            'target_type' => 'url',
            'target_url' => '/',
        ]);

        expect($item->label)->toBe('Home');
        $this->assertDatabaseHas('webms_menu_items', ['menu_id' => $menu->id, 'label' => 'Home']);
    });
});

describe('Page Rendering', function () {
    it('renders the menu list', function () {
        $this->actingAs($this->user)
            ->get(route('webms.admin.menu.index'))
            ->assertStatus(200);
    });

    it('renders the menu item manager', function () {
        $menu = CmsMenu::factory()->create();

        $this->actingAs($this->user)
            ->get(route('webms.admin.menu.items', ['menuId' => $menu->id]))
            ->assertStatus(200);
    });
});

describe('Create Menu', function () {
    it('can create a menu via Livewire component', function () {
        Livewire::actingAs($this->user)
            ->test('webms::admin.menu-list')
            ->set('form.name', 'Footer Menu')
            ->set('form.position', 'footer')
            ->call('save')
            ->assertDispatched('webms-notify');

        $this->assertDatabaseHas('webms_menus', [
            'name' => 'Footer Menu',
            'position' => 'footer',
        ]);
    });

    it('validates required fields', function () {
        Livewire::actingAs($this->user)
            ->test('webms::admin.menu-list')
            ->set('form.name', '')
            ->set('form.position', '')
            ->call('save')
            ->assertHasErrors([
                'form.name' => 'required',
                'form.position' => 'required',
            ]);
    });
});

describe('ACL', function () {
    it('denies access to menu list without permission', function () {
        $noPermUser = webmsUser();

        $this->actingAs($noPermUser)
            ->get(route('webms.admin.menu.index'))
            ->assertForbidden();
    });
});

describe('Delete Menu', function () {
    it('can delete a menu via Livewire component', function () {
        $menu = CmsMenu::factory()->create(['name' => 'To Delete']);

        Livewire::actingAs($this->user)
            ->test('webms::admin.menu-list')
            ->call('delete', $menu->delete_token)
            ->assertDispatched('webms-notify');

        $this->assertDatabaseMissing('webms_menus', ['id' => $menu->id]);
    });
});
