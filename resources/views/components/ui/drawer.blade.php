{{-- A named drawer owns its `drawerOpen` (webmsDrawer) and listens for
     open-drawer-{name} / close-drawer-{name}; an unnamed one reads the
     parent Alpine scope's `drawerOpen`. --}}
<div
    x-cloak
    @if ($name) x-data="webmsDrawer()"
        @open-drawer-{{ $name }}.window="drawerOpen = true"
        @close-drawer-{{ $name }}.window="drawerOpen = false" @endif
    @keydown.escape.window="drawerOpen = false"
>
    <div
        class="webms-drawer-backdrop"
        @click="drawerOpen = false"
        :class="drawerOpen ? 'block' : 'hidden'"
    ></div>
    <div
        {{ $attributes->class('webms-drawer-panel') }}
        id="{{ $drawerId }}"
        role="dialog"
        aria-labelledby="{{ $drawerId }}-title"
        tabindex="-1"
        :class="drawerOpen ? 'transform-none' : 'translate-x-full'"
    >
        <div class="webms-drawer-header">
            <h5
                class="webms-drawer-title"
                id="{{ $drawerId }}-title"
            >
                @if ($icon)
                    <span
                        class="{{ $icon }} mr-2"
                        aria-hidden="true"
                    ></span>
                @endif
                {{ $title }}
            </h5>
            <button
                class="webms-drawer-close"
                type="button"
                aria-controls="{{ $drawerId }}"
                @click="drawerOpen = false"
            >
                <span class="ph ph-x"></span>
                <span class="sr-only">{{ __('Close') }}</span>
            </button>
        </div>

        <div class="webms-drawer-body">
            {{ $slot }}
        </div>

        @isset($footer)
            <div class="webms-drawer-footer">
                {{ $footer }}
            </div>
        @endisset
    </div>
</div>
