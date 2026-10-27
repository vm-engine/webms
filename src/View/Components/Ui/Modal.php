<?php

declare(strict_types=1);

namespace VmEngine\WebMS\View\Components\Ui;

use Illuminate\View\Component;

class Modal extends Component
{
    public function __construct(
        public string $name = 'modal',
        public string $maxWidth = 'xl',
        public bool $show = false,
        public ?string $title = null,
    ) {}

    public function maxWidthClass(): string
    {
        return in_array($this->maxWidth, ['sm', 'md', 'lg', 'xl', '2xl', '3xl', '4xl', '5xl', '6xl', '7xl'], true)
            ? 'max-w-'.$this->maxWidth
            : 'max-w-xl';
    }

    public function render()
    {
        return view('webms::components.ui.modal');
    }
}
