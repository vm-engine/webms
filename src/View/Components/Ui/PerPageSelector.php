<?php

declare(strict_types=1);

namespace VmEngine\WebMS\View\Components\Ui;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\View\Component;

class PerPageSelector extends Component
{
    /** @param  LengthAwarePaginator<int, mixed>  $paginator */
    public function __construct(
        public LengthAwarePaginator $paginator,
    ) {}

    public function render()
    {
        return view('webms::components.ui.per-page-selector');
    }
}
