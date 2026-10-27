<div
    x-cloak
    @keydown.escape.window="drawerOpen = false"
>
    <div
        class="webms-drawer-backdrop"
        @click="drawerOpen = false"
        :class="drawerOpen ? 'block' : 'hidden'"
    ></div>
    <div
        class="webms-drawer-panel"
        id="drawer-example"
        aria-labelledby="drawer-label"
        tabindex="-1"
        :class="drawerOpen ? 'transform-none' : 'translate-x-full'"
    >
        <h5
            class="webms-drawer-title"
            id="drawer-label"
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
            aria-controls="drawer-example"
            @click="drawerOpen = false"
        >
            <span class="ph ph-x"></span>
            <span class="sr-only">{{ __('Close') }}</span>
        </button>

        {{ $slot }}
    </div>
</div>
