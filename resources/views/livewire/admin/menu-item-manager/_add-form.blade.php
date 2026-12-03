{{-- Shared add-item form body. Props: targetType, wireModel* --}}
<div class="grid gap-4 sm:grid-cols-3">
    <flux:field>
        <flux:label for="newLabel">{{ __('webms::labels.label') }} <span class="text-red-500">*</span></flux:label>
        <flux:input
            id="newLabel"
            type="text"
            wire:model="newLabel"
        />
        <flux:error name="newLabel" />
        @foreach (\VmEngine\WebMS\Support\CmsLocale::secondary() as $locale)
            <flux:input
                type="text"
                placeholder="{{ __('webms::labels.label') }} ({{ strtoupper($locale) }})"
                aria-label="{{ __('webms::labels.label') }} ({{ strtoupper($locale) }})"
                wire:model="newLabelTranslations.{{ $locale }}"
            />
            <flux:error name="newLabelTranslations.{{ $locale }}" />
        @endforeach
    </flux:field>
    <flux:field>
        <flux:label>{{ __('webms::labels.target_type') }}</flux:label>
        <x-ui::adv-select
            wire:model.live="newTargetType"
            :options="$this->targetTypeOptions"
        />
    </flux:field>
    <div>
        @include('webms::livewire.admin.menu-item-manager._target-selector', [
            'targetType' => $newTargetType,
            'wireModelUrl' => 'newTargetUrl',
            'wireModelTargetId' => 'newTargetId',
        ])
    </div>
    <div class="flex items-end">
        <flux:checkbox
            wire:model="newOpenNewTab"
            label="{{ __('webms::labels.open_new_tab') }}"
        />
    </div>
    @if (in_array($newTargetType, ['album_list', 'download_list']))
        @include('webms::livewire.admin.partials._custom-rendering-fields', [
            'viewModel' => 'newCustomView',
            'layoutModel' => 'newCustomLayout',
            'wrapperClass' => 'sm:col-span-3',
        ])
    @endif
    <div class="flex items-end sm:col-start-3">
        <flux:button
            class="w-full"
            variant="primary"
            icon="plus"
            wire:click="addItem"
        >{{ __('webms::labels.add_item') }}</flux:button>
    </div>
</div>
