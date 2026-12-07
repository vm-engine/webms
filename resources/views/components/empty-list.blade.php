@props(['title', 'filtered' => false])
{{-- Empty table cell: what is missing, plus the add button (slot). A search with no hits offers neither. --}}
<x-ui::empty-state :title="$filtered ? __('webms::labels.no_data') : $title">
    @unless ($filtered)
        {{ $slot }}
    @endunless
</x-ui::empty-state>
