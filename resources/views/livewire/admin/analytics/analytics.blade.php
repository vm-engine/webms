<div x-data="{ pageName: '{{ $this->title() }}' }">
    @include('webms::partials.breadcrumbs', ['breadcrumbs' => $this->breadcrumbs])

    @if ($this->isDummyMode)
        <div class="mb-6">
            <x-webms::ui.alert
                type="warning"
                :message="__('webms::labels.analytics_dummy_notice')"
                :dismissible="false"
            />
        </div>
    @endif

    <div class="mb-6 flex flex-wrap items-center justify-end gap-3">
        <div class="w-48">
            <select class="form-input" aria-label="{{ __('webms::labels.analytics') }}" wire:model.live="range">
                @foreach ($this->rangeOptions as $option)
                    <option value="{{ $option['value'] }}">{{ $option['label'] }}</option>
                @endforeach
            </select>
        </div>

        @webmsCan('webms.analytics.update')
        <button class="btn secondary" type="button" wire:click="refresh" wire:loading.attr="disabled">
            <span class="ph ph-arrows-clockwise" wire:loading.class="animate-spin" wire:target="refresh"></span>
            {{ __('webms::labels.analytics_refresh') }}
        </button>
        @endwebmsCan
    </div>

    <div class="space-y-6">
        <livewire:webms::admin.analytics-panel lazy source="ga" :range="$range" wire:key="ga-{{ $range }}-{{ $version }}" />
        <livewire:webms::admin.analytics-panel lazy source="gsc" :range="$range" wire:key="gsc-{{ $range }}-{{ $version }}" />
    </div>
</div>
