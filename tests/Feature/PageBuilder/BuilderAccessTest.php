<?php

declare(strict_types=1);

use VmEngine\WebMS\Models\CmsBuilderPage;
use VmEngine\WebMS\Support\AdminNav;

beforeEach(function () {
    $this->page = CmsBuilderPage::factory()->create();

    $this->stranger = webmsUser(['tag']);

    $this->editor = webmsUser(['builder']);
});

it('guards every builder route', function (string $route, bool $needsId) {
    $params = $needsId ? ['id' => $this->page->id] : [];

    $this->actingAs($this->stranger)->get(route($route, $params))->assertForbidden();
    $this->actingAs($this->editor)->get(route($route, $params))->assertOk();
})->with([
    'list' => ['webms.admin.builder.index', false],
    'form' => ['webms.admin.builder.form', false],
    'editor' => ['webms.admin.builder.editor', true],
    'canvas' => ['webms.admin.builder.canvas', true],
]);

it('shows Page Builder right after Pages in the nav', function () {
    $routes = array_column(AdminNav::items(), 'route');

    expect(array_slice($routes, 0, 2))->toBe(['page.index', 'builder.index']);
});
