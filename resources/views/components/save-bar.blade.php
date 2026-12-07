@props(['back', 'can'])
{{-- Sticky Back/Save bar for small forms that submit with wire:submit (long editors use form-layout). --}}
<div class="sticky bottom-4 z-10 mt-6 flex items-center justify-between gap-4 rounded-lg border border-zinc-200 bg-white/90 px-4 py-3 shadow-xs backdrop-blur dark:border-white/10 dark:bg-zinc-900/90">
    <flux:button
        variant="ghost"
        icon="x-mark"
        :href="$back"
        wire:navigate
    >{{ __('webms::labels.cancel') }}</flux:button>
    @webmsCan($can)
        <flux:button
            type="submit"
            variant="primary"
            icon="check"
            wire:loading.attr="disabled"
            wire:target="save"
        >{{ __('webms::labels.save') }}</flux:button>
    @endwebmsCan
</div>
