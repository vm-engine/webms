<?php

declare(strict_types=1);

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Blade;

it('renders each ported ui component with its webms alpine data', function (string $template, string $expected) {
    expect(Blade::render($template, ['paginator' => new LengthAwarePaginator([], 0, 10)]))->toContain($expected);
})->with([
    'adv-select' => ['<x-webms::ui.adv-select wire-model="form.tags" />', 'webmsAdvSelect('],
    'confirm-dialog' => ['<x-webms::ui.confirm-dialog />', 'webmsConfirmDialog('],
    'datepicker' => ['<x-webms::ui.datepicker wire:model="date" />', 'webmsDatepicker('],
    'modal' => ['<x-webms::ui.modal name="edit">Body</x-webms::ui.modal>', 'webmsModal('],
    'toastr' => ['<x-webms::ui.toastr />', 'webmsToastrRoot('],
    'toggler' => ['<x-webms::ui.toggler name="active" label="Active" />', 'webmsToggler'],
    'panel' => ['<x-webms::ui.panel title="Box">Inside</x-webms::ui.panel>', 'Inside'],
    'badge' => ['<x-webms::ui.badge color="green">Live</x-webms::ui.badge>', 'Live'],
    'alert' => ['<x-webms::ui.alert type="warning" message="Careful" />', 'Careful'],
    'drawer' => ['<x-webms::ui.drawer title="Filters">Inside</x-webms::ui.drawer>', 'Filters'],
    'search-box' => ['<x-webms::ui.search-box wire:model.live="q" />', 'webms-search-box'],
    'stat-tile' => ['<x-webms::ui.stat-tile label="Views" value="12" />', 'Views'],
    'per-page-selector' => ['<x-webms::ui.per-page-selector :paginator="$paginator" />', '<select'],
]);

it('listens to the package event names, not synapse ones', function () {
    expect(Blade::render('<x-webms::ui.toastr />'))->toContain('webms-notify')->not->toContain('@notify.window')
        ->and(Blade::render('<x-webms::ui.confirm-dialog />'))->toContain('webms-confirm')->toContain('webms-confirmed');
});

it('leaves no synapse references in the kit', function () {
    $root = dirname(__DIR__, 2);
    $files = [...glob($root.'/resources/views/components/ui/*.blade.php'), ...glob($root.'/src/View/Components/Ui/*.php')];

    foreach ($files as $file) {
        expect((string) file_get_contents($file))->not->toMatch('/synapse|synapps|RteSetup/i', $file);
    }
});

it('leaves an unnamed drawer on the parent scope drawerOpen, with ids unique per drawer', function () {
    $html = Blade::render('<x-webms::ui.drawer title="A">a</x-webms::ui.drawer><x-webms::ui.drawer title="B">b</x-webms::ui.drawer>');

    preg_match_all('/\bid="(drawer-[^"]+)"/', $html, $ids);

    expect($html)->not->toContain('x-data')
        ->and($ids[1])->toHaveCount(4)
        ->and(array_unique($ids[1]))->toHaveCount(4);
});

it('opens and closes a named drawer by window event and derives its ids from the name', function () {
    $html = Blade::render('<x-webms::ui.drawer name="filters" title="Filters">Body</x-webms::ui.drawer>');

    expect($html)->toContain('x-data="webmsDrawer()"')
        ->toContain('@open-drawer-filters.window="drawerOpen = true"')
        ->toContain('@close-drawer-filters.window="drawerOpen = false"')
        ->toContain('id="drawer-filters"')
        ->toContain('aria-labelledby="drawer-filters-title"')
        ->toContain('aria-controls="drawer-filters"')
        ->toContain('role="dialog"');
});

it('escapes the drawer title', function () {
    expect(Blade::render('<x-webms::ui.drawer title="<b>x</b>">Body</x-webms::ui.drawer>'))
        ->toContain('&lt;b&gt;x&lt;/b&gt;');
});

it('forwards attributes onto the drawer panel', function () {
    expect(Blade::render('<x-webms::ui.drawer title="T" class="w-96" data-test="x">Body</x-webms::ui.drawer>'))
        ->toMatch('/<div[^>]*class="webms-drawer-panel w-96"[^>]*data-test="x"/');
});

it('renders the drawer body in a scrolling region and an optional pinned footer after it', function () {
    $without = Blade::render('<x-webms::ui.drawer title="T">Body</x-webms::ui.drawer>');
    $with = Blade::render('<x-webms::ui.drawer title="T">Body<x-slot:footer><button>Save</button></x-slot:footer></x-webms::ui.drawer>');

    expect($without)->toMatch('/class="webms-drawer-body"[^>]*>\s*Body/')
        ->not->toContain('webms-drawer-footer')
        ->and($with)->toMatch('/webms-drawer-body[\s\S]*Body[\s\S]*class="webms-drawer-footer"[^>]*>\s*<button>Save<\/button>/');
});

it('indents adv-select dropdown options by their depth', function () {
    expect(Blade::render('<x-webms::ui.adv-select wire-model="parentId" :options="[]" />'))
        ->toMatch('/class="adv-select-option"[^>]*:style="optionIndent\(item\)"/');
});

it('registers the drawer and option indent in the admin js', function () {
    $js = (string) file_get_contents(dirname(__DIR__, 2).'/resources/js/webms-admin.js');

    expect($js)->toContain("Alpine.data('webmsDrawer'")->toContain('optionIndent(item)');
});
