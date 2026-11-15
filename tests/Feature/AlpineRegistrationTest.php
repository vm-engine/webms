<?php

declare(strict_types=1);

// alpine:init fires once per full page load. After a wire:navigate from another layout these
// entries load with Alpine already running, so an alpine:init-only registration never runs and
// the page logs "Undefined variable: <component>".
it('registers its Alpine components even when Alpine is already running', function (string $file) {
    $source = (string) file_get_contents(dirname(__DIR__, 2).'/resources/js/'.$file);

    expect($source)->toContain("window.Alpine ? register() : document.addEventListener('alpine:init', register)")
        ->not->toContain("document.addEventListener('alpine:init', () =>");
})->with(['webms-admin-cms.js', 'webms-frontend.js']);

// <x-webms::ui.datepicker> renders on admin forms and on public field-filter bars,
// so both built bundles must register it (flatpickr comes from the component's @assets).
it('ships the datepicker registration in the admin and frontend bundles', function (string $bundle) {
    expect((string) file_get_contents(dirname(__DIR__, 2).'/resources/dist/'.$bundle))->toContain("Alpine.data('webmsDatepicker'");
})->with(['webms-admin.js', 'webms-frontend.js']);

it('loads flatpickr from the datepicker component itself', function () {
    expect((string) file_get_contents(dirname(__DIR__, 2).'/resources/views/components/ui/datepicker.blade.php'))
        ->toContain('@assets')
        ->toContain("AssetController::url('flatpickr/flatpickr.min.js')");
});

// Livewire re-runs <body> scripts on every wire:navigate; re-running the admin bundle
// throws "Identifier 'registerWebmsAdmin' has already been declared".
it('loads the admin bundles once across wire:navigate visits', function () {
    $this->actingAs(webmsSuperUser())
        ->get(route('webms.admin.page.index'))
        ->assertOk()
        ->assertSeeInOrder(['data-navigate-once', 'sortable/Sortable.min.js', 'data-navigate-once', 'webms-admin.js'], false);
});

it('ships the page builder Alpine components in the bundles their layouts load', function (string $bundle, string $component) {
    expect((string) file_get_contents(dirname(__DIR__, 2).'/resources/dist/'.$bundle))->toContain("Alpine.data('{$component}'");
})->with([
    ['webms-admin.js', 'cmsBuilderEditor'],
    ['webms-admin.js', 'cmsBuilderSlugForm'],
    ['webms-frontend.js', 'cmsBuilderCanvas'],
]);

it('keeps inline scripts out of the builder views', function () {
    foreach (glob(dirname(__DIR__, 2).'/resources/views/livewire/*/builder-*/*.blade.php') as $view) {
        expect((string) file_get_contents($view))->not->toContain('<script', $view);
    }
});
