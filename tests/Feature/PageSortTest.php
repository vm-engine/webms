<?php

declare(strict_types=1);

use Livewire\Livewire;
use VmEngine\WebMS\Models\CmsPage;
use VmEngine\WebMS\Services\CmsPageService;
use VmEngine\WebMS\Tests\Fixtures\User;

require_once __DIR__.'/MediaGallery/helpers.php';

beforeEach(function () {
    $this->user = webmsUser(['page']);

    $this->parent = CmsPage::factory()->create(['slug' => 'parent', 'full_slug' => 'parent', 'sort_order' => 0]);
    $this->a = CmsPage::factory()->create(['parent_id' => $this->parent->id, 'slug' => 'a', 'full_slug' => 'parent/a', 'sort_order' => 0]);
    $this->b = CmsPage::factory()->create(['parent_id' => $this->parent->id, 'slug' => 'b', 'full_slug' => 'parent/b', 'sort_order' => 1]);
    $this->c = CmsPage::factory()->create(['parent_id' => $this->parent->id, 'slug' => 'c', 'full_slug' => 'parent/c', 'sort_order' => 2]);
});

describe('CmsPageService::reorderChildren', function () {
    it('persists the new order of children', function () {
        app(CmsPageService::class)->reorderChildren($this->parent->id, [$this->c->id, $this->a->id, $this->b->id]);

        expect($this->parent->children()->pluck('id')->all())
            ->toBe([$this->c->id, $this->a->id, $this->b->id]);
    });

    it('ignores ids that belong to another parent and never re-parents', function () {
        $other = CmsPage::factory()->create(['slug' => 'other', 'full_slug' => 'other', 'sort_order' => 5]);

        app(CmsPageService::class)->reorderChildren($this->parent->id, [$other->id, $this->b->id, $this->a->id, $this->c->id]);

        $other->refresh();
        expect($other->parent_id)->toBeNull()
            ->and($other->sort_order)->toBe(5)
            ->and($this->parent->children()->pluck('id')->all())
            ->toBe([$this->b->id, $this->a->id, $this->c->id]);
    });

    it('reorders root pages when parent id is null', function () {
        $second = CmsPage::factory()->create(['slug' => 'second', 'full_slug' => 'second', 'sort_order' => 1]);

        app(CmsPageService::class)->reorderChildren(null, [$second->id, $this->parent->id, $this->a->id]);

        expect($second->refresh()->sort_order)->toBe(0)
            ->and($this->parent->refresh()->sort_order)->toBe(1)
            ->and($this->a->refresh()->sort_order)->toBe(0);
    });
});

describe('page-list drag sorting', function () {
    it('saves a new child order via updateOrder', function () {
        Livewire::actingAs($this->user)
            ->test('webms::admin.page-list')
            ->call('updateOrder', $this->parent->id, [$this->b->id, $this->c->id, $this->a->id])
            ->assertDispatched('webms-notify');

        expect($this->parent->children()->pluck('id')->all())
            ->toBe([$this->b->id, $this->c->id, $this->a->id]);
    });

    it('shows drag handles on sortable child rows', function () {
        Livewire::actingAs($this->user)
            ->test('webms::admin.page-list')
            ->assertSeeHtml('data-sort-group="'.$this->parent->id.'"')
            ->assertSeeHtml('class="drag-handle');
    });

    it('forbids reordering without update permission', function () {
        $viewer = webmsUser();
        User::$abilities[$viewer->id][] = 'webms.page.read';

        Livewire::actingAs($viewer)
            ->test('webms::admin.page-list')
            ->assertDontSeeHtml('class="drag-handle')
            ->call('updateOrder', $this->parent->id, [$this->c->id, $this->b->id, $this->a->id])
            ->assertForbidden();

        expect($this->a->refresh()->sort_order)->toBe(0);
    });

    it('hides root drag handles from non-devs and forbids root reordering', function () {
        $second = CmsPage::factory()->create(['slug' => 'second', 'full_slug' => 'second', 'sort_order' => 1]);

        Livewire::actingAs($this->user)
            ->test('webms::admin.page-list')
            ->assertDontSeeHtml('data-root-handle')
            ->call('updateOrder', null, [$second->id, $this->parent->id])
            ->assertForbidden();

        expect($second->refresh()->sort_order)->toBe(1);
    });

    it('lets a dev drag-sort root pages', function () {
        $second = CmsPage::factory()->create(['slug' => 'second', 'full_slug' => 'second', 'sort_order' => 1]);

        Livewire::actingAs(mgDev())
            ->test('webms::admin.page-list')
            ->assertSeeHtml('data-root-handle')
            ->call('updateOrder', null, [$second->id, $this->parent->id])
            ->assertDispatched('webms-notify');

        expect($second->refresh()->sort_order)->toBe(0);
    });

    it('hides root drag handles while filtering by status', function () {
        CmsPage::factory()->create(['slug' => 'second', 'full_slug' => 'second', 'sort_order' => 1]);

        Livewire::actingAs(mgDev())
            ->test('webms::admin.page-list')
            ->set('filterStatus', 'published')
            ->assertDontSeeHtml('data-root-handle');
    });
});

describe('CmsPageService::getParentOptions', function () {
    it('lists parents in tree order with a depth instead of a dash prefix, excluding the page itself', function () {
        $about = CmsPage::factory()->create(['title' => 'About', 'slug' => 'about', 'full_slug' => 'about']);
        $team = CmsPage::factory()->create(['title' => 'Team', 'slug' => 'team', 'full_slug' => 'about/team', 'parent_id' => $about->id]);
        $history = CmsPage::factory()->create(['title' => 'History', 'slug' => 'history', 'full_slug' => 'about/history', 'parent_id' => $about->id]);

        $options = app(CmsPageService::class)->getParentOptions($team->id);

        $ours = array_values(array_filter($options, fn (array $o): bool => in_array($o['value'], [$about->id, $team->id, $history->id], true)));

        expect($options[0]['value'])->toBe('')
            ->and($ours)->toBe([
                ['value' => $about->id, 'label' => 'About', 'depth' => 0],
                ['value' => $history->id, 'label' => 'History', 'depth' => 1],
            ]);
    });
});
