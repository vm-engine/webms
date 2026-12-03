{{-- Edit form shared across all 3 levels --}}
<div class="space-y-3 p-4">
    <div class="grid gap-3 sm:grid-cols-3">
        <flux:field>
            <flux:label>{{ __('webms::labels.label') }} <span class="text-red-500">*</span></flux:label>
            <flux:input
                type="text"
                wire:model="editLabel"
            />
            <flux:error name="editLabel" />
            @foreach (\VmEngine\WebMS\Support\CmsLocale::secondary() as $locale)
                <flux:input
                    type="text"
                    placeholder="{{ __('webms::labels.label') }} ({{ strtoupper($locale) }})"
                    aria-label="{{ __('webms::labels.label') }} ({{ strtoupper($locale) }})"
                    wire:model="editLabelTranslations.{{ $locale }}"
                />
                <flux:error name="editLabelTranslations.{{ $locale }}" />
            @endforeach
        </flux:field>
        <flux:field>
            <flux:label>{{ __('webms::labels.target_type') }}</flux:label>
            <x-ui::adv-select
                wire:model.live="editTargetType"
                :options="$this->targetTypeOptions"
            />
        </flux:field>
        <div>
            @include('webms::livewire.admin.menu-item-manager._target-selector', [
                'targetType' => $editTargetType,
                'wireModelUrl' => 'editTargetUrl',
                'wireModelTargetId' => 'editTargetId',
            ])
        </div>
        <flux:field>
            <flux:label>{{ __('webms::labels.parent') }}</flux:label>
            <x-ui::adv-select
                wire:model.live="editParentId"
                :options="$this->parentOptions"
            />
        </flux:field>
    </div>
    <flux:checkbox
        wire:model="editOpenNewTab"
        label="{{ __('webms::labels.open_new_tab') }}"
    />
    @if (in_array($editTargetType, ['album_list', 'download_list']))
        @include('webms::livewire.admin.partials._custom-rendering-fields', [
            'viewModel' => 'editCustomView',
            'layoutModel' => 'editCustomLayout',
        ])
    @endif
    <div class="flex gap-2">
        <flux:button
            size="sm"
            variant="primary"
            icon="check"
            wire:click="saveEdit"
        >{{ __('webms::labels.save') }}</flux:button>
        <flux:button
            size="sm"
            wire:click="cancelEdit"
        >{{ __('webms::labels.cancel') }}</flux:button>
    </div>
</div>
