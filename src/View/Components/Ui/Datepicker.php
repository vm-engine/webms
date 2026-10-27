<?php

declare(strict_types=1);

namespace VmEngine\WebMS\View\Components\Ui;

use Illuminate\View\Component;

class Datepicker extends Component
{
    public function __construct(
        public string $flatpickr = '{}'
    ) {}

    public function render()
    {
        return view('webms::components.ui.datepicker');
    }
}
