<?php

declare(strict_types=1);

it('renders the admin shell on a Flux sidebar with the toast stack and confirm dialog', function () {
    $html = $this->actingAs(webmsSuperUser())
        ->get(route('webms.admin.page.index'))
        ->assertOk()
        ->getContent();

    expect($html)->toContain('data-flux-sidebar')
        ->toContain('x-data="uiToastr"')
        ->toContain('x-data="uiConfirmDialog"');
});

it('keeps the sidebar navigation in the shell and marks the current item', function () {
    $this->actingAs(webmsSuperUser())
        ->get(route('webms.admin.page.index'))
        ->assertOk()
        ->assertSee(route('webms.admin.page.index'), false)
        ->assertSee('aria-current="page"', false);
});
