<?php

declare(strict_types=1);

namespace VmEngine\WebMS\View\Components\Ui;

use Illuminate\View\Component;

class SearchBox extends Component
{
    public function __construct(
        public ?string $placeholder = null,
    ) {}

    public function render()
    {
        return view('webms::components.ui.search-box');
    }
}
