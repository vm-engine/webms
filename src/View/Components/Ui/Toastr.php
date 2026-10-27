<?php

declare(strict_types=1);

namespace VmEngine\WebMS\View\Components\Ui;

use Illuminate\View\Component;

class Toastr extends Component
{
    public function render()
    {
        return view('webms::components.ui.toastr');
    }
}
