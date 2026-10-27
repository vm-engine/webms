<?php

declare(strict_types=1);

namespace VmEngine\WebMS\View\Components\Ui;

use Illuminate\View\Component;

class Toggler extends Component
{
    /** The input id, resolved once so the label's `for` matches it. */
    public string $componentId;

    public function __construct(
        public string $id = '',
        public string $name = '',
        public string $label = '',
        public bool $checked = false,
        public string $activeColor = 'green',
        public bool $inline = false,
    ) {
        $this->componentId = $this->id ?: ($this->name ?: 'toggler-'.uniqid());
    }

    public function activeColorClass(): string
    {
        $color = in_array($this->activeColor, ['green', 'blue', 'brand', 'red', 'yellow', 'purple'], true) ? $this->activeColor : 'green';

        return 'webms-toggler-'.$color;
    }

    public function render()
    {
        return view('webms::components.ui.toggler');
    }
}
