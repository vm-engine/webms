<?php

declare(strict_types=1);

namespace VmEngine\WebMS\View\Components;

use Illuminate\Support\ViewErrorBag;
use Illuminate\View\Component;
use Illuminate\View\View;
use VmEngine\WebMS\Support\CmsLocale;

/**
 * One input (text, textarea or rich-text editor) per secondary locale, bound
 * to {model}.{locale}.{field} and shown by the enclosing cmsLocaleTabs scope.
 */
class TranslationInput extends Component
{
    /** @var list<string> */
    public array $locales;

    /** Livewire's shared error bag; empty when rendered outside a request (tests, previews). */
    public ViewErrorBag $errors;

    /**
     * @param  array<string, array<string, string>>  $values  the form's translations (seeds the RTE)
     */
    public function __construct(
        public string $field,
        public string $label,
        public string $type = 'text',
        public string $placeholder = '',
        public array $values = [],
        public int $rows = 3,
        public int $height = 400,
        public string $model = 'form.translations',
    ) {
        $this->locales = CmsLocale::secondary();
        $this->errors = view()->shared('errors') ?? new ViewErrorBag;
    }

    public function shouldRender(): bool
    {
        return $this->locales !== [];
    }

    public function fieldName(string $locale): string
    {
        return "{$this->model}.{$locale}.{$this->field}";
    }

    public function inputId(string $locale): string
    {
        return str_replace('.', '-', $this->fieldName($locale));
    }

    public function render(): View
    {
        return view('webms::components.translation-input');
    }
}
