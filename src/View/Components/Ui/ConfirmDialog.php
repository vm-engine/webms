<?php

declare(strict_types=1);

namespace VmEngine\WebMS\View\Components\Ui;

use Illuminate\View\Component;

class ConfirmDialog extends Component
{
    public function __construct(
        public ?string $title = 'Confirm Action',
        public ?string $message = 'Are you sure you want to proceed?',
        public ?string $confirmText = 'Confirm',
        public ?string $cancelText = 'Cancel',
        public ?string $confirmColor = 'danger',
        public ?string $icon = 'ph ph-warning-circle',
    ) {}

    public function render()
    {
        return view('webms::components.ui.confirm-dialog');
    }
}
