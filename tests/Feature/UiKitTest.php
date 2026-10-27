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
