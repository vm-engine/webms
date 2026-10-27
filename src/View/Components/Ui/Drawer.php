<?php

declare(strict_types=1);

namespace VmEngine\WebMS\View\Components\Ui;

use Illuminate\View\Component;

class Drawer extends Component
{
    public function __construct(
        public string $title,
        public ?string $icon = null,
    ) {}

    public function render()
    {
        return view('webms::components.ui.drawer');
    }
}
