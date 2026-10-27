{{--
    Badge Component

    A pill-shaped status/label badge with color variants and an optional icon.

    Props:
    - color (string): 'gray', 'brand', 'success', 'warning', 'danger', 'info' (default: 'gray')
    - size (string): 'sm', 'md' (default: 'md')
    - icon (string): Optional icon class — Phosphor (recommended) e.g. 'ph ph-check', or FontAwesome e.g. 'ph ph-check'

    Usage Examples:

    <x-webms::ui.badge color="success">Active</x-webms::ui.badge>
    <x-webms::ui.badge color="danger" size="sm">Overdue</x-webms::ui.badge>
    <x-webms::ui.badge color="success" icon="ph ph-check">Verified</x-webms::ui.badge>
--}}

<span
    class="webms-badge webms-badge-{{ $color }} webms-badge-{{ $size }}"
    {{ $attributes }}
>
    @if ($icon)
        <i class="{{ $icon }} webms-badge-icon"></i>
    @endif
    {{ $slot }}
</span>
