<?php

declare(strict_types=1);

namespace VmEngine\WebMS\View\Components\Ui;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use VmEngine\WebMS\Http\Controllers\AssetController;

/**
 * Jodit rich-text editor bound to a Livewire property (deferred, like wire:model).
 * Jodit is self-hosted (resources/dist/jodit). Always clean the submitted HTML
 * server-side (Purifier::clean($html, 'webms_rte')).
 */
class Rte extends Component
{
    /**
     * @param  string  $field  the Livewire property, e.g. "body" or "form.body"
     * @param  list<string>|null  $buttons  Jodit toolbar button names; the default set when null
     * @param  string|null  $extension  name registered with window.webmsRte.extend() to add buttons/options
     * @param  array<string, mixed>  $extensionConfig  handed to that extension
     */
    public function __construct(
        public string $field,
        public ?string $value = '',
        public int $height = 360,
        public ?array $buttons = null,
        public ?string $extension = null,
        public array $extensionConfig = [],
    ) {}

    public function inputId(): string
    {
        return 'rte-'.str_replace(['.', '[', ']'], '-', $this->field);
    }

    /**
     * Config handed to the webmsRte Alpine component (resources/js/webms-rte.js).
     *
     * @return array<string, mixed>
     */
    public function config(): array
    {
        $config = ['field' => $this->field, 'height' => $this->height];

        if ($this->buttons !== null) {
            $config['buttons'] = $this->buttons;
        }

        if ($this->extension !== null) {
            $config['extension'] = $this->extension;
            $config['extensionConfig'] = $this->extensionConfig;
        }

        return $config;
    }

    /**
     * @return array{css: string, js: string, runtime: string}
     */
    public function assets(): array
    {
        return [
            'css' => AssetController::url('jodit/jodit.min.css'),
            'js' => AssetController::url('jodit/jodit.min.js'),
            'runtime' => AssetController::url('webms-rte.js'),
        ];
    }

    public function render(): View
    {
        return view('webms::components.ui.rte');
    }
}
