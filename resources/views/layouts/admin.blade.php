{{--
    Default WebMS admin layout (config webms.admin.layout), built on Flux and vm-engine/ui-kit.
    A custom layout must render {{ $slot }}, load the host app assets (Flux + Tailwind), the webms
    admin bundle, <x-ui::toastr /> and <x-ui::confirm-dialog />.
--}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >
    <meta
        name="csrf-token"
        content="{{ csrf_token() }}"
    >
    <title>{{ isset($title) ? $title . ' - ' : '' }}{{ __('webms::menu.be.parent') }} - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @fluxAppearance
    @livewireStyles
</head>

<body class="min-h-screen bg-white dark:bg-zinc-800">
    <flux:sidebar
        class="border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900"
        sticky
        collapsible="mobile"
    >
        <flux:sidebar.header>
            <flux:sidebar.brand
                name="{{ __('webms::menu.be.parent') }}"
                href="{{ route('webms.admin.index') }}"
                wire:navigate
            />
            <flux:sidebar.collapse class="lg:hidden" />
        </flux:sidebar.header>

        <x-webms::admin-sidebar />
    </flux:sidebar>

    <flux:header class="lg:hidden">
        <flux:sidebar.toggle
            class="lg:hidden"
            icon="bars-2"
            inset="left"
        />
        <flux:spacer />
    </flux:header>

    <flux:main>
        {{ $slot }}
    </flux:main>

    <x-ui::toastr />
    <x-ui::confirm-dialog />

    {{-- Body scripts re-run on every wire:navigate; these register globals once. --}}
    <script
        data-navigate-once
        nonce="{{ csp_nonce() }}"
        src="{{ \VmEngine\WebMS\Http\Controllers\AssetController::url('sortable/Sortable.min.js') }}"
    ></script>
    <script
        data-navigate-once
        nonce="{{ csp_nonce() }}"
        src="{{ \VmEngine\WebMS\Http\Controllers\AssetController::url('webms-admin.js') }}"
    ></script>
    @livewireScripts
    @fluxScripts
</body>

</html>
