{{--
    Default public-site layout. Viewers pass $title, $description and (optionally)
    $ogImage. Custom layouts (config webms.frontend.layout or per-item custom
    layouts) should keep the <x-webms::…> head/footer components below.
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
    <title>{{ $title ?? config('app.name') }}</title>
    @if (!empty($description))
        <meta
            name="description"
            content="{{ $description }}"
        >
    @endif
    @if (!empty($ogImage))
        <meta
            property="og:image"
            content="{{ url($ogImage) }}"
        >
    @endif
    <x-webms::analytics-head />
    <x-webms::hreflang />
    <x-webms::feed-links />
    <link
        rel="stylesheet"
        href="{{ \VmEngine\WebMS\Http\Controllers\AssetController::url('phosphor.css') }}"
    >
    <link
        rel="stylesheet"
        href="{{ \VmEngine\WebMS\Http\Controllers\AssetController::url('webms-frontend.css') }}"
    >
    <script
        nonce="{{ csp_nonce() }}"
        src="{{ \VmEngine\WebMS\Http\Controllers\AssetController::url('webms-frontend.js') }}"
        defer
    ></script>
    @livewireStyles
</head>

<body class="webms-site">
    <main class="webms-site__main">
        {{ $slot }}
    </main>
    <x-webms::cookie-consent />
    @livewireScripts
</body>

</html>
