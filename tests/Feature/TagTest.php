<?php

declare(strict_types=1);

use Livewire\Livewire;
use VmEngine\WebMS\Models\CmsTag;

beforeEach(function () {
    $this->user = webmsUser(['tag']);
});

describe('Model Factory', function () {
    it('can create a tag using factory', function () {
        $tag = CmsTag::factory()->create([
            'name' => 'Laravel',
            'slug' => 'laravel',
        ]);

        expect($tag->name)->toBe('Laravel')
            ->and($tag->slug)->toBe('laravel');

        $this->assertDatabaseHas('webms_tags', ['slug' => 'laravel']);
    });
});

describe('Page Rendering', function () {
    it('renders the tag list', function () {
        $this->actingAs($this->user)
            ->get(route('webms.admin.tag.index'))
            ->assertStatus(200);
    });
});

describe('Create Tag', function () {
    it('can create a tag via Livewire component', function () {
        Livewire::actingAs($this->user)
            ->test('webms::admin.tag-list')
            ->set('form.name', 'PHP')
            ->set('form.slug', 'php')
            ->call('save')
            ->assertDispatched('webms-notify');

        $this->assertDatabaseHas('webms_tags', [
            'name' => 'PHP',
            'slug' => 'php',
        ]);
    });

    it('validates required fields', function () {
        Livewire::actingAs($this->user)
            ->test('webms::admin.tag-list')
            ->set('form.name', '')
            ->set('form.slug', '')
            ->call('save')
            ->assertHasErrors([
                'form.name' => 'required',
                'form.slug' => 'required',
            ]);
    });

    it('validates slug uniqueness', function () {
        CmsTag::factory()->create(['name' => 'Existing', 'slug' => 'existing-tag']);

        Livewire::actingAs($this->user)
            ->test('webms::admin.tag-list')
            ->set('form.name', 'Another')
            ->set('form.slug', 'existing-tag')
            ->call('save')
            ->assertHasErrors(['form.slug' => 'unique']);
    });
});

describe('Delete Tag', function () {
    it('can delete a tag via Livewire component', function () {
        $tag = CmsTag::factory()->create(['name' => 'To Delete']);

        Livewire::actingAs($this->user)
            ->test('webms::admin.tag-list')
            ->call('delete', $tag->delete_token)
            ->assertDispatched('webms-notify');

        $this->assertDatabaseMissing('webms_tags', ['id' => $tag->id]);
    });
});
