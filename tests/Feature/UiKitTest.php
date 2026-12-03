<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;

// The admin UI comes from Flux and vm-engine/ui-kit. Only the datepicker stays, for the public field-filter bars.
it('keeps just the frontend datepicker of the old admin kit', function () {
    $root = dirname(__DIR__, 2);

    expect(Blade::render('<x-webms::ui.datepicker wire:model="date" />'))->toContain('webmsDatepicker(')
        ->and(glob($root.'/resources/views/components/ui/*.blade.php'))->toHaveCount(1)
        ->and(glob($root.'/src/View/Components/Ui/*.php'))->toHaveCount(1)
        ->and($root.'/resources/dist/webms-admin.css')->not->toBeFile();
});
