@props([
    'id' => '',
    'name' => '',
    'label' => '',
    'checked' => false,
    'activeColor' => 'green',
    'inline' => false,
])

@if ($inline)
    <div
        data-checked="{{ $checked ? 'true' : 'false' }}"
        x-data="webmsTogglerInline({{ $checked ? 'true' : 'false' }})"
    >
        <label
            class="webms-toggler-label-inline"
            for="{{ $componentId }}"
            {{ $attributes->only(['title', 'wire:click']) }}
        >
            <div class="relative">
                <input
                    class="sr-only"
                    id="{{ $componentId }}"
                    name="{{ $name }}"
                    type="checkbox"
                    x-model="active"
                    {{ $attributes->only(['@change', 'wire:model', 'wire:loading']) }}
                />
                <div
                    class="webms-toggler-track"
                    :class="active ? '{{ $activeColorClass() }}' : 'webms-toggler-off'"
                ></div>
                <div
                    class="webms-toggler-thumb"
                    :class="active ? 'translate-x-full' : 'translate-x-0'"
                ></div>
            </div>
        </label>
    </div>
@else
    <div x-data="webmsToggler($wire.entangle('{{ $attributes->wire('model')->value() }}').live)">
        <label
            class="webms-toggler-label"
            for="{{ $componentId }}"
        >
            <div class="relative">
                <input
                    class="sr-only"
                    id="{{ $componentId }}"
                    name="{{ $name }}"
                    type="checkbox"
                    x-model="active"
                />
                <div
                    class="webms-toggler-track"
                    :class="active ? '{{ $activeColorClass() }}' : 'webms-toggler-off'"
                ></div>
                <div
                    class="webms-toggler-thumb"
                    :class="active ? 'translate-x-full' : 'translate-x-0'"
                ></div>
            </div>
            @if ($label)
                <span>{{ $label }}</span>
            @else
                <span x-text="active ? 'Active' : 'Inactive'"></span>
            @endif
        </label>
    </div>
@endif

