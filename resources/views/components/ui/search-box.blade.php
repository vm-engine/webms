{{--
    Search Box Component

    A text input with a search icon fixed to the left, and an optional
    trailing slot for an appended action (e.g. a filter-drawer toggle button).

    Props:
    - placeholder (string): Optional input placeholder (no hardcoded default — pass a translated string)

    Slots:
    - trailing: Optional element appended after the input (e.g. a filter button)

    All other attributes (wire:model, id, name, ...) are passed through to the <input>.

    Usage Examples:

    <x-webms::ui.search-box
        :placeholder="__('pm::client.search_placeholder')"
        wire:model.live.debounce="q"
    />

    <x-webms::ui.search-box placeholder="Search..." wire:model.live.debounce="q">
        <x-slot:trailing>
            <button type="button" class="btn" @click="drawerOpen = true">
                <span class="ph ph-funnel"></span>
            </button>
        </x-slot:trailing>
    </x-webms::ui.search-box>
--}}

<div class="webms-search-box">
    <span class="webms-search-box-icon">
        <i class="ph ph-magnifying-glass"></i>
    </span>

    <input
        type="text"
        placeholder="{{ $placeholder }}"
        {{ $attributes->merge(['class' => 'webms-search-box-input ' . (isset($trailing) ? 'webms-search-box-has-trailing' : '')]) }}
    />

    @isset($trailing)
        <div class="webms-search-box-trailing">{{ $trailing }}</div>
    @endisset
</div>
