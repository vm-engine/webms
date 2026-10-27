<?php

declare(strict_types=1);

use Livewire\Livewire;
use VmEngine\WebMS\Enums\AlbumType;
use VmEngine\WebMS\Models\CmsAlbum;

beforeEach(function () {
    $this->user = webmsUser(['gallery.album', 'gallery.banner', 'gallery.image']);
});

describe('Model Factory', function () {
    it('can create an album using factory', function () {
        $album = CmsAlbum::factory()->create([
            'title' => 'Summer 2024',
            'slug' => 'summer-2024',
        ]);

        expect($album->title)->toBe('Summer 2024');
        $this->assertDatabaseHas('webms_albums', ['slug' => 'summer-2024']);
    });
});

describe('Page Rendering', function () {
    it('renders the album list', function () {
        $this->actingAs($this->user)
            ->get(route('webms.admin.album.index'))
            ->assertStatus(200);
    });

    it('renders the add album form', function () {
        $this->actingAs($this->user)
            ->get(route('webms.admin.album.form'))
            ->assertStatus(200);
    });

    it('renders the edit album form', function () {
        $album = CmsAlbum::factory()->create();

        $this->actingAs($this->user)
            ->get(route('webms.admin.album.form', ['id' => $album->id]))
            ->assertStatus(200);
    });
});

describe('Create Album', function () {
    it('can create an album via Livewire component', function () {
        Livewire::actingAs($this->user)
            ->test('webms::admin.album-form')
            ->set('form.title', 'My Gallery')
            ->set('form.slug', 'my-gallery')
            ->set('form.type', 'normal')
            ->set('form.status', 'active')
            ->call('save')
            ->assertRedirect(route('webms.admin.album.index'));

        $this->assertDatabaseHas('webms_albums', [
            'title' => 'My Gallery',
            'slug' => 'my-gallery',
        ]);
    });

    it('validates required fields', function () {
        Livewire::actingAs($this->user)
            ->test('webms::admin.album-form')
            ->set('form.title', '')
            ->set('form.slug', '')
            ->call('save')
            ->assertHasErrors([
                'form.title' => 'required',
                'form.slug' => 'required',
            ]);
    });
});

describe('Update Album', function () {
    it('can update an album via Livewire component', function () {
        $album = CmsAlbum::factory()->create([
            'title' => 'Old Gallery',
            'slug' => 'old-gallery',
        ]);

        Livewire::actingAs($this->user)
            ->test('webms::admin.album-form', ['id' => $album->id])
            ->assertSet('form.title', 'Old Gallery')
            ->set('form.title', 'New Gallery')
            ->set('form.slug', 'new-gallery')
            ->call('save')
            ->assertRedirect(route('webms.admin.album.index'));

        $this->assertDatabaseHas('webms_albums', [
            'id' => $album->id,
            'title' => 'New Gallery',
        ]);
    });
});

describe('Delete Album', function () {
    it('can delete an album via Livewire component', function () {
        $album = CmsAlbum::factory()->create(['title' => 'To Delete']);

        Livewire::actingAs($this->user)
            ->test('webms::admin.album-list')
            ->call('delete', $album->delete_token)
            ->assertDispatched('webms-notify');

        $this->assertDatabaseMissing('webms_albums', ['id' => $album->id]);
    });
});

describe('ACL', function () {
    it('denies access to album list without permission', function () {
        $noPermUser = webmsUser();

        $this->actingAs($noPermUser)
            ->get(route('webms.admin.album.index'))
            ->assertForbidden();
    });
});

describe('Fallback Route Sync', function () {
    it('registers fallback route for active normal album', function () {
        CmsAlbum::factory()->create([
            'slug' => 'my-photos',
            'type' => AlbumType::Normal,
            'status' => 'active',
        ]);

        $this->assertDatabaseHas('webms_routes', [
            'slug' => 'gallery/my-photos',
        ]);
    });

    it('does not register fallback route for banner albums', function () {
        CmsAlbum::factory()->create([
            'slug' => 'homepage-banner',
            'type' => AlbumType::Banner,
            'status' => 'active',
        ]);

        $this->assertDatabaseMissing('webms_routes', [
            'slug' => 'gallery/homepage-banner',
        ]);
    });

    it('does not register fallback route for inactive albums', function () {
        CmsAlbum::factory()->create([
            'slug' => 'inactive-album',
            'type' => AlbumType::Normal,
            'status' => 'inactive',
        ]);

        $this->assertDatabaseMissing('webms_routes', [
            'slug' => 'gallery/inactive-album',
        ]);
    });

    it('removes fallback route when album is deleted', function () {
        $album = CmsAlbum::factory()->create([
            'slug' => 'deletable-album',
            'type' => AlbumType::Normal,
            'status' => 'active',
        ]);

        $this->assertDatabaseHas('webms_routes', ['slug' => 'gallery/deletable-album']);

        $album->delete();

        $this->assertDatabaseMissing('webms_routes', ['slug' => 'gallery/deletable-album']);
    });
});
