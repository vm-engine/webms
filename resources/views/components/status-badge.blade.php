@props(['color' => 'gray'])
{{-- Status pill on Flux. Takes the legacy color names (gray, brand, success, warning, danger, info). --}}
<flux:badge
    size="sm"
    :color="['success' => 'green', 'warning' => 'amber', 'danger' => 'red', 'info' => 'sky', 'brand' => 'indigo'][$color] ?? 'zinc'"
    {{ $attributes }}
>{{ $slot }}</flux:badge>
