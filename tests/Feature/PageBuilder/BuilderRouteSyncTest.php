<?php

declare(strict_types=1);

use VmEngine\WebMS\Models\CmsBuilderPage;
use VmEngine\WebMS\Models\WebmsRoute;

it('registers a route for a published builder page and forgets it when unpublished', function () {
    $page = CmsBuilderPage::factory()->published()->create(['slug' => 'landing']);

    expect(WebmsRoute::where('slug', 'landing')->value('handler'))->toBe('webms::frontend.builder-page-viewer');

    $page->update(['status' => 'draft']);

    expect(WebmsRoute::where('slug', 'landing')->exists())->toBeFalse();
});

it('moves the route when the slug changes', function () {
    $page = CmsBuilderPage::factory()->published()->create(['slug' => 'old']);

    $page->update(['slug' => 'new']);

    expect(WebmsRoute::where('slug', 'old')->exists())->toBeFalse()
        ->and(WebmsRoute::where('slug', 'new')->exists())->toBeTrue();
});

it('does not route a draft builder page', function () {
    CmsBuilderPage::factory()->create(['slug' => 'wip']);

    expect(WebmsRoute::where('slug', 'wip')->exists())->toBeFalse();
});
