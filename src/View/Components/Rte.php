<?php

declare(strict_types=1);

namespace VmEngine\WebMS\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

/**
 * The CMS rich-text field (<x-webms::rte>): the Jodit editor.
 */
class Rte extends Component
{
    public function __construct(
        public string $name,
        public string $value = '',
        public int $height = 400,
    ) {}

    public function render(): View
    {
        return view('webms::components.rte');
    }
}
