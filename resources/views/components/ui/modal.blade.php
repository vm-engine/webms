@props([
    'name' => 'modal',
    'maxWidth' => 'xl',
    'title' => null,
])

<div
    style="display: none;"
    x-data="webmsModal({{ json_encode($name) }})"
    @open-modal-{{ $name }}.window="open()"
    @close-modal-{{ $name }}.window="close()"
    @keydown.escape.window="show && close()"
    x-show="show"
    x-cloak
    {{ $attributes }}
>
    <!-- Backdrop -->
    <div
        class="webms-modal-backdrop"
        x-show="show"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="close()"
    ></div>

    <!-- Modal Container -->
    <div
        class="webms-modal-container"
        x-show="show"
        @click.self="close()"
    >
        <div
            class="webms-modal-panel {{ $maxWidthClass() }}"
            @if ($title) role="dialog" aria-modal="true" aria-labelledby="modal-{{ $name }}-title" @endif
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            @click.stop
        >
            @if ($title)
                <div class="webms-modal-header">
                    <h3 class="webms-modal-title" id="modal-{{ $name }}-title">{{ $title }}</h3>
                    <button class="webms-modal-close" type="button" @click="$dispatch('close-modal-{{ $name }}')">
                        <span class="sr-only">{{ __('Close') }}</span><span class="ph ph-x text-xl" aria-hidden="true"></span>
                    </button>
                </div>
            @endif
            {{ $slot }}
            @isset($footer)
                <div class="webms-modal-footer">
                    {{ $footer }}
                </div>
            @endisset
        </div>
    </div>
</div>

