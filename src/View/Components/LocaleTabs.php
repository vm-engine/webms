<?php

declare(strict_types=1);

namespace VmEngine\WebMS\View\Components;

use Illuminate\Support\ViewErrorBag;
use Illuminate\View\Component;
use Illuminate\View\View;
use VmEngine\WebMS\Support\CmsLocale;

/**
 * Language tab bar for a translatable form. Must sit inside an element with
 * x-data="cmsLocaleTabs('<primary>')" (set on the <form>).
 */
class LocaleTabs extends Component
{
    public string $primary;

    /** @var list<string> */
    public array $locales;

    /** Livewire's shared error bag; empty when rendered outside a request (tests, previews). */
    public ViewErrorBag $errors;

    /**
     * @param  array<string, array<string, string>>  $values  the form's translations, for the filled marker
     */
    public function __construct(
        public array $values = [],
        public string $model = 'form.translations',
    ) {
        $this->primary = CmsLocale::primary();
        $this->locales = CmsLocale::all();
        $this->errors = view()->shared('errors') ?? new ViewErrorBag;
    }

    public function shouldRender(): bool
    {
        return CmsLocale::secondary() !== [];
    }

    public function isFilled(string $locale): bool
    {
        return array_filter($this->values[$locale] ?? [], fn (string $value): bool => trim($value) !== '') !== [];
    }

    /**
     * Whether a secondary locale's tab holds a validation error.
     */
    public function hasError(string $locale): bool
    {
        return $locale !== $this->primary && $this->errors->has("{$this->model}.{$locale}.*");
    }

    public function render(): View
    {
        return view('webms::components.locale-tabs');
    }
}
