<?php

declare(strict_types=1);

namespace VmEngine\WebMS\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;
use VmEngine\WebMS\WebMS;

/**
 * The CMS rich-text editor: Jodit with file insertion through
 * vm-engine/file-manager's picker when it is enabled, else through WebMS's own
 * upload endpoint (Jodit's built-in uploader).
 */
class Jodit extends Component
{
    public function __construct(
        public string $name,
        public string $value = '',
        public int $height = 400,
    ) {}

    /**
     * The CMS toolbar: everything here survives the webms_rte purifier. The file
     * buttons are added by the editor extension (resources/js/webms-admin-cms.js).
     *
     * @return list<string>
     */
    public function buttons(): array
    {
        return ['undo', 'redo', '|', 'paragraph', '|', 'bold', 'italic', '|', 'left', 'center', 'right', '|', 'ul', 'ol', '|', 'link'];
    }

    public function usesFileManager(): bool
    {
        return WebMS::fileManagerEnabled();
    }

    public function extension(): string
    {
        return $this->usesFileManager() ? 'webms-fm' : 'webms-upload';
    }

    /**
     * Config handed to the editor extension.
     *
     * @return array<string, mixed>
     */
    public function extensionConfig(): array
    {
        $labels = [
            'image' => (string) __('webms::labels.rte_insert_image'),
            'file' => (string) __('webms::labels.rte_insert_file'),
            'video' => (string) __('webms::labels.rte_insert_video'),
        ];

        if ($this->usesFileManager()) {
            return ['pickerKey' => $this->pickerKey(), 'labels' => $labels];
        }

        return [
            'uploadUrl' => route('webms.admin.editor.upload'),
            'csrf' => csrf_token(),
            'labels' => $labels,
        ];
    }

    public function pickerKey(): string
    {
        return 'jodit-'.$this->name;
    }

    /**
     * Wrapper class that hides the picker's form row (only its modal is used).
     */
    public function pickerClass(): string
    {
        return 'webms-jodit-fm-'.str_replace(['.', '[', ']'], '-', $this->name);
    }

    public function render(): View
    {
        return view('webms::components.jodit');
    }
}
