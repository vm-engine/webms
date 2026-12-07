{{-- Shared "Custom Rendering" card (starts collapsed). Expects: $fields (array of ['model', 'label', 'help', 'placeholder', optional 'id', 'wide']) --}}
@webmsDev
<x-webms::card
    :title="__('webms::labels.custom_rendering')"
    collapsible
    collapsed
>
    <div class="grid gap-4 sm:grid-cols-2">
        @foreach ($fields as $field)
            <flux:field @class(['sm:col-span-2' => $field['wide'] ?? false])>
                <flux:label :for="$field['id'] ?? null">{{ __('webms::labels.'.$field['label']) }}</flux:label>
                <flux:input
                    :id="$field['id'] ?? null"
                    type="text"
                    wire:model="{{ $field['model'] }}"
                    :placeholder="$field['placeholder']"
                />
                <flux:error name="{{ $field['model'] }}" />
                <flux:description>{{ __('webms::labels.'.$field['help']) }}</flux:description>
            </flux:field>
        @endforeach
    </div>
</x-webms::card>
@endwebmsDev
