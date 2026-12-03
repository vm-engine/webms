<div x-data="{ pageName: '{{ $this->title() }}' }">
    @include('webms::partials.breadcrumbs', ['breadcrumbs' => $this->breadcrumbs])

    @if ($this->isDummyMode)
        <flux:callout class="mb-6" variant="warning" icon="exclamation-triangle">
            <flux:callout.text>{{ __('webms::labels.analytics_dummy_notice') }}</flux:callout.text>
        </flux:callout>
    @endif

    <div class="mb-6 flex flex-wrap items-center justify-end gap-3">
        <div class="w-48">
            <flux:select aria-label="{{ __('webms::labels.analytics') }}" wire:model.live="range">
                @foreach ($this->rangeOptions as $option)
                    <flux:select.option value="{{ $option['value'] }}">{{ $option['label'] }}</flux:select.option>
                @endforeach
            </flux:select>
        </div>

        @webmsCan('webms.analytics.update')
            <flux:button icon="arrow-path" wire:click="refresh" wire:loading.attr="disabled">
                {{ __('webms::labels.analytics_refresh') }}
            </flux:button>
        @endwebmsCan
    </div>

    <div class="space-y-6">
        <livewire:webms::admin.analytics-panel lazy source="ga" :range="$range" wire:key="ga-{{ $range }}-{{ $version }}" />
        <livewire:webms::admin.analytics-panel lazy source="gsc" :range="$range" wire:key="gsc-{{ $range }}-{{ $version }}" />
    </div>
</div>
