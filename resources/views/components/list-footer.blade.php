@props(['paginator'])
{{-- Page-size select (bound to the list's $limit) beside the pagination links. --}}
@if ($paginator->total() > 0)
<div class="flex flex-wrap items-center gap-3">
    <div class="w-20 flex-none">
        <flux:select
            wire:model.live="limit"
            size="sm"
            :label="null"
            aria-label="{{ __('webms::labels.items_per_page') }}"
        >
            @foreach ([10, 15, 25, 50] as $size)
                <flux:select.option value="{{ $size }}">{{ $size }}</flux:select.option>
            @endforeach
        </flux:select>
    </div>
    <div class="min-w-0 flex-1 basis-64">
        <flux:pagination :paginator="$paginator" />
    </div>
</div>
@endif
