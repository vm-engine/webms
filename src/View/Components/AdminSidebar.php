<?php

declare(strict_types=1);

namespace VmEngine\WebMS\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;
use VmEngine\WebMS\Support\AdminNav;

/**
 * The admin sidebar navigation (<x-webms::admin-sidebar />).
 */
class AdminSidebar extends Component
{
    /**
     * @return list<array{label: string, url: string, icon: string, active: bool}>
     */
    public function items(): array
    {
        return AdminNav::visible();
    }

    public function render(): View
    {
        return view('webms::components.admin-sidebar');
    }
}
