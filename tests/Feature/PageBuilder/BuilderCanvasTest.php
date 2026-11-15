<?php

declare(strict_types=1);

use Livewire\Livewire;
use VmEngine\WebMS\Models\CmsArticle;
use VmEngine\WebMS\Services\CmsBuilderPageService;

beforeEach(function () {
    $this->user = webmsUser(['builder']);

    $this->service = app(CmsBuilderPageService::class);
    $this->page = $this->service->create(['title' => 'Home', 'slug' => 'home', 'template' => 'sidebar-right']);
    $this->widget = $this->service->addWidget($this->page, 'main', 'articles');
});

it('renders the draft with edit chrome inside the frontend layout', function () {
    $this->actingAs($this->user)->get(route('webms.admin.builder.canvas', ['id' => $this->page->id]))
        ->assertOk()
        ->assertSee('webms-site', false)
        ->assertSee('wire:sort:group-id="sidebar"', false)
        ->assertSee('wire:sort:item="'.$this->widget.'"', false)
        ->assertSee('webms-builder-canvas [html:has(&)]:overflow-x-clip [body:has(&)]:overflow-x-clip', false);
});

it('renders the draft without chrome in preview mode', function () {
    CmsArticle::factory()->create();

    $this->actingAs($this->user)->get(route('webms.admin.builder.canvas', ['id' => $this->page->id, 'preview' => 1]))
        ->assertOk()
        ->assertDontSee('wire:sort', false)
        ->assertSee('webms-builder-region--main', false);
});

it('moves and duplicates widgets and tells the shell', function () {
    $component = Livewire::actingAs($this->user)->test('webms::admin.builder-canvas', ['id' => $this->page->id]);

    $component->call('moveWidget', $this->widget, 0, 'sidebar')->assertDispatched('webms-builder-changed');
    expect(array_column($this->page->fresh()->layout_draft['regions']['sidebar']['widgets'], 'id'))->toBe([$this->widget]);

    $component->call('duplicateWidget', $this->widget)->assertDispatched('webms-builder-changed');
    expect($this->page->fresh()->layout_draft['regions']['sidebar']['widgets'])->toHaveCount(2);
});

it('notifies instead of crashing for a stale widget id', function () {
    Livewire::actingAs($this->user)->test('webms::admin.builder-canvas', ['id' => $this->page->id])
        ->call('duplicateWidget', 'gone')
        ->assertDispatched('webms-notify', variant: 'danger')
        ->assertNotDispatched('webms-builder-changed');
});

it('forbids users without update permission', function () {
    $reader = webmsUser([], ['webms.builder.read']);

    Livewire::actingAs($reader)->test('webms::admin.builder-canvas', ['id' => $this->page->id])->assertForbidden();
});
