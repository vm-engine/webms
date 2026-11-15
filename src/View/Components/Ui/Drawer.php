<?php

declare(strict_types=1);

namespace VmEngine\WebMS\View\Components\Ui;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\View\Component;

class Drawer extends Component
{
    /** Panel id; the title is `{id}-title`. */
    public string $drawerId;

    public function __construct(
        public string $title,
        public ?string $icon = null,
        /** Opens/closes by `open-drawer-{name}` / `close-drawer-{name}`; null = the parent scope's `drawerOpen`. */
        public ?string $name = null,
    ) {
        $this->drawerId = 'drawer-'.($name ?? Str::lower(Str::random(8)));
    }

    public function render(): View
    {
        return view('webms::components.ui.drawer');
    }
}
