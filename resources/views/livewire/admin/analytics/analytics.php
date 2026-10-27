<?php

declare(strict_types=1);

use Illuminate\Contracts\Auth\Access\Authorizable;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use VmEngine\WebMS\Enums\AnalyticsRange;
use VmEngine\WebMS\Services\Analytics\FakeGoogleApiClient;
use VmEngine\WebMS\Services\Analytics\GoogleApiClient;
use VmEngine\WebMS\Support\AnalyticsCache;
use VmEngine\WebMS\Support\Breadcrumbs;

new class extends Component
{
    #[Url]
    public string $range = '28';

    /** Part of the panels' wire:key, so a refresh remounts them. */
    public int $version = 1;

    public function mount(): void
    {
        $this->range = (AnalyticsRange::tryFrom($this->range) ?? AnalyticsRange::Last28)->value;
        $this->version = AnalyticsCache::version();

    }

    public function updatedRange(): void
    {
        $this->range = (AnalyticsRange::tryFrom($this->range) ?? AnalyticsRange::Last28)->value;
    }

    public function title(): string
    {
        return __('webms::labels.analytics');
    }

    public function refresh(): void
    {
        $user = Auth::user();

        if (! ($user instanceof Authorizable && $user->can('webms.analytics.update'))) {
            $this->dispatch('webms-notify', variant: 'danger', title: 'Error', message: __('webms::labels.no_permission'));

            return;
        }

        AnalyticsCache::flush();
        $this->version = AnalyticsCache::version();
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    #[Computed]
    public function rangeOptions(): array
    {
        return AnalyticsRange::options();
    }

    #[Computed]
    public function isDummyMode(): bool
    {
        return app(GoogleApiClient::class) instanceof FakeGoogleApiClient;
    }

    #[Computed]
    public function breadcrumbs(): Breadcrumbs
    {
        return Breadcrumbs::make(label: __('webms::labels.analytics'), icon: 'ph ph-chart-line');
    }

    public function render()
    {
        return $this->view()
            ->layout((string) config('webms.admin.layout', 'webms::layouts.admin'))
            ->title($this->title());
    }
};
