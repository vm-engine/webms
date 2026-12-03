<?php

declare(strict_types=1);

use Livewire\Livewire;
use VmEngine\WebMS\Models\CmsBuilderPage;

beforeEach(function () {
    $this->user = webmsUser(['builder']);
});

it('lists builder pages and filters by search', function () {
    CmsBuilderPage::factory()->create(['title' => 'Landing Promo']);
    CmsBuilderPage::factory()->create(['title' => 'Careers']);

    Livewire::actingAs($this->user)->test('webms::admin.builder-page-list')
        ->assertSee('Landing Promo')->assertSee('Careers')
        ->set('q', 'Land')
        ->assertSee('Landing Promo')->assertDontSee('Careers');
});

it('deletes with a valid token and refuses a forged one', function () {
    $page = CmsBuilderPage::factory()->create();

    Livewire::actingAs($this->user)->test('webms::admin.builder-page-list')
        ->call('delete', 'forged')
        ->assertDispatched('ui-notify', variant: 'danger')
        ->call('delete', $page->delete_token)
        ->assertDispatched('ui-notify', variant: 'success');

    expect(CmsBuilderPage::find($page->id))->toBeNull();
});

it('renders delete buttons with tokens, never raw ids', function () {
    $page = CmsBuilderPage::factory()->create();

    Livewire::actingAs($this->user)->test('webms::admin.builder-page-list')
        ->assertSeeHtml($page->delete_token)
        ->assertDontSeeHtml('wire:click="delete('.$page->id.')"');
});

it('forbids deleting without the delete permission', function () {
    $page = CmsBuilderPage::factory()->create();
    $reader = webmsUser([], ['webms.builder.read']);

    Livewire::actingAs($reader)->test('webms::admin.builder-page-list')
        ->call('delete', $page->delete_token)
        ->assertForbidden();

    expect(CmsBuilderPage::find($page->id))->not->toBeNull();
});
