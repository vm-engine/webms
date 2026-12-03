@props(['href', 'label', 'icon' => 'pencil-square'])
{{-- Icon-only link button for a table row action (edit, add child, ...). --}}
<flux:tooltip :content="$label">
    <flux:button
        size="sm"
        variant="ghost"
        square
        :icon="$icon"
        :aria-label="$label"
        :href="$href"
        wire:navigate
    />
</flux:tooltip>
