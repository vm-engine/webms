{{--
    Alert Component

    A flexible alert component with multiple variants and dismissible functionality.

    Props:
    - type (string): Alert type - 'success', 'warning', 'danger'/'error', 'info' (default: 'info')
    - title (string): Optional alert title
    - message (string): Optional alert message (can also use slot for HTML content)
    - dismissible (bool): Whether alert can be closed (default: true)
    - icon (string): Custom FontAwesome icon class (auto-assigned based on type if not provided)
    - border (bool): Show left border accent (default: false)
    - solid (bool): Use solid background instead of light variant (default: false)

    Usage Examples:

    Basic alert with message:
    <x-webms::ui.alert type="success" message="Operation completed successfully!" />

    Alert with title and message:
    <x-webms::ui.alert
        type="warning"
        title="Warning"
        message="Please review your changes before submitting."
    />

    Non-dismissible alert:
    <x-webms::ui.alert
        type="danger"
        :dismissible="false"
        message="This is a critical error that requires attention."
    />

    Alert with custom content (using slot):
    <x-webms::ui.alert type="info" title="Information">
        <p>You can use <strong>HTML</strong> content here.</p>
        <a href="#" class="underline">Learn more</a>
    </x-webms::ui.alert>

    Border accent style:
    <x-webms::ui.alert type="success" :border="true" message="Success with border accent" />

    Solid background style:
    <x-webms::ui.alert type="info" :solid="true" message="Solid background alert" />
--}}

<div
    class="webms-alert webms-{{ $typeClass() }} {{ $border ? 'webms-alert-bordered' : '' }} {{ $solid ? 'webms-alert-solid' : '' }}"
    role="alert"
    x-data="{ show: true }"
    x-show="show"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 transform scale-95"
    x-transition:enter-end="opacity-100 transform scale-100"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100 transform scale-100"
    x-transition:leave-end="opacity-0 transform scale-95"
    {{ $attributes }}
>
    <div class="webms-alert-body">
        {{-- Icon --}}
        @if ($icon)
            <div class="webms-alert-icon-wrap">
                <i class="{{ $icon }} webms-alert-icon"></i>
            </div>
        @endif

        {{-- Content --}}
        <div class="webms-alert-content">
            @if ($title)
                <h3 class="webms-alert-title">
                    {{ $title }}
                </h3>
            @endif

            @if ($message)
                <p class="webms-alert-message">
                    {{ $message }}
                </p>
            @endif

            @if ($slot->isNotEmpty())
                <div class="webms-alert-message">
                    {{ $slot }}
                </div>
            @endif
        </div>

        {{-- Dismiss Button --}}
        @if ($dismissible)
            <button
                class="webms-alert-close"
                type="button"
                aria-label="Close alert"
                @click="show = false"
            >
                <svg
                    class="h-4 w-4"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M6 18L18 6M6 6l12 12"
                    />
                </svg>
            </button>
        @endif
    </div>
</div>
