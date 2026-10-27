<?php

declare(strict_types=1);

use Livewire\Livewire;
use VmEngine\WebMS\Models\CmsSection;

beforeEach(function () {
    $this->user = webmsUser(['article.section']);
});

describe('Model Factory', function () {
    it('can create a section using factory', function () {
        $section = CmsSection::factory()->create([
            'title' => 'Blog',
            'slug' => 'blog',
        ]);

        expect($section->title)->toBe('Blog')
            ->and($section->slug)->toBe('blog');

        $this->assertDatabaseHas('webms_sections', ['slug' => 'blog']);
    });
});

describe('Page Rendering', function () {
    it('renders the section list', function () {
        $this->actingAs($this->user)
            ->get(route('webms.admin.section.index'))
            ->assertStatus(200);
    });

    it('renders the add section form', function () {
        $this->actingAs($this->user)
            ->get(route('webms.admin.section.form'))
            ->assertStatus(200);
    });

    it('renders the edit section form', function () {
        $section = CmsSection::factory()->create();

        $this->actingAs($this->user)
            ->get(route('webms.admin.section.form', ['id' => $section->id]))
            ->assertStatus(200);
    });
});

describe('Create Section', function () {
    it('can create a section via Livewire component', function () {
        Livewire::actingAs($this->user)
            ->test('webms::admin.section-form')
            ->set('form.title', 'News')
            ->set('form.slug', 'news')
            ->set('form.status', 'published')
            ->call('save')
            ->assertRedirect(route('webms.admin.section.index'));

        $this->assertDatabaseHas('webms_sections', [
            'title' => 'News',
            'slug' => 'news',
        ]);
    });

    it('validates required fields', function () {
        Livewire::actingAs($this->user)
            ->test('webms::admin.section-form')
            ->set('form.title', '')
            ->set('form.slug', '')
            ->call('save')
            ->assertHasErrors([
                'form.title' => 'required',
                'form.slug' => 'required',
            ]);
    });
});

describe('Update Section', function () {
    it('can update a section via Livewire component', function () {
        $section = CmsSection::factory()->create([
            'title' => 'Old News',
            'slug' => 'old-news',
        ]);

        Livewire::actingAs($this->user)
            ->test('webms::admin.section-form', ['id' => $section->id])
            ->assertSet('form.title', 'Old News')
            ->set('form.title', 'Latest News')
            ->set('form.slug', 'latest-news')
            ->call('save')
            ->assertRedirect(route('webms.admin.section.index'));

        $this->assertDatabaseHas('webms_sections', [
            'id' => $section->id,
            'title' => 'Latest News',
        ]);
    });
});

describe('Delete Section', function () {
    it('can delete a section via Livewire component', function () {
        $section = CmsSection::factory()->create(['title' => 'To Delete']);

        Livewire::actingAs($this->user)
            ->test('webms::admin.section-list')
            ->call('delete', $section->delete_token)
            ->assertDispatched('webms-notify');

        $this->assertDatabaseMissing('webms_sections', ['id' => $section->id]);
    });
});

describe('ACL', function () {
    it('denies access to section list without permission', function () {
        $noPermUser = webmsUser();

        $this->actingAs($noPermUser)
            ->get(route('webms.admin.section.index'))
            ->assertForbidden();
    });
});

describe('Fallback Route Sync', function () {
    it('registers fallback route when published section is created', function () {
        CmsSection::factory()->create([
            'slug' => 'tech-news',
            'status' => 'published',
        ]);

        $this->assertDatabaseHas('webms_routes', [
            'slug' => 'tech-news',
        ]);
    });

    it('does not register fallback route for draft sections', function () {
        CmsSection::factory()->draft()->create(['slug' => 'draft-section']);

        $this->assertDatabaseMissing('webms_routes', [
            'slug' => 'draft-section',
        ]);
    });

    it('removes fallback route when section is deleted', function () {
        $section = CmsSection::factory()->create([
            'slug' => 'removable',
            'status' => 'published',
        ]);

        $this->assertDatabaseHas('webms_routes', ['slug' => 'removable']);

        $section->delete();

        $this->assertDatabaseMissing('webms_routes', ['slug' => 'removable']);
    });
});
