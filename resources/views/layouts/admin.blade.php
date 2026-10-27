{{--
    Default WebMS admin layout (config webms.admin.layout). A custom layout must
    render {{ $slot }} and load the same assets, toastr and confirm dialog.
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
    <link
        rel="stylesheet"
        href="{{ \VmEngine\WebMS\Http\Controllers\AssetController::url('phosphor.css') }}"
    >
    <link
        rel="stylesheet"
        href="{{ \VmEngine\WebMS\Http\Controllers\AssetController::url('webms-admin.css') }}"
    >
    @livewireStyles
</head>

<body
    class="min-h-screen bg-gray-50 text-gray-800 dark:bg-gray-950 dark:text-gray-100"
    x-data="webmsAdminShell"
>
    <div class="flex min-h-screen">
        {{-- Sidebar: fixed drawer below lg, static column from lg up --}}
        <div
            class="fixed inset-0 z-30 bg-gray-900/40 lg:hidden"
            x-show="sidebarOpen"
            x-on:click="closeSidebar()"
            x-cloak
        ></div>
        <aside
            class="fixed inset-y-0 left-0 z-40 w-64 -translate-x-full border-r border-gray-200 bg-white transition-transform lg:static lg:translate-x-0 dark:border-gray-800 dark:bg-gray-900"
            x-bind:class="sidebarClass"
        >
            <div class="flex h-16 items-center gap-2 border-b border-gray-200 px-6 dark:border-gray-800">
                <i
                    class="ph ph-newspaper text-brand-500 text-2xl"
                    aria-hidden="true"
                ></i>
                <a
                    class="text-lg font-semibold"
                    href="{{ route('webms.admin.index') }}"
                    wire:navigate
                >{{ __('webms::menu.be.parent') }}</a>
            </div>
            <x-webms::admin-sidebar />
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <header
                class="flex h-16 items-center gap-3 border-b border-gray-200 bg-white px-4 lg:px-6 dark:border-gray-800 dark:bg-gray-900"
            >
                {{-- Wrapper carries lg:hidden: the unlayered .btn display rule outranks utilities. --}}
                <div class="lg:hidden">
                    <button
                        class="btn btn-icon secondary"
                        type="button"
                        aria-label="{{ __('webms::labels.toggle_menu') }}"
                        x-on:click="toggleSidebar()"
                    >
                        <i
                            class="ph ph-list"
                            aria-hidden="true"
                        ></i>
                    </button>
                </div>
                <span class="truncate text-sm text-gray-500 dark:text-gray-400">{{ config('app.name') }}</span>
            </header>

            <main class="mx-auto w-full max-w-(--breakpoint-2xl) flex-1 p-4 md:p-6">
                {{ $slot }}
            </main>
        </div>
    </div>

    <x-webms::ui.toastr />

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
</body>

</html>
