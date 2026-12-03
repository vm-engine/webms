{{-- Inline add sub-item form. Props: parentLabel --}}
<div class="border-t border-zinc-200 bg-zinc-50 p-4 dark:border-zinc-700 dark:bg-white/5">
    <p class="mb-3 text-xs font-semibold uppercase tracking-wide text-zinc-500 dark:text-zinc-400">
        {{ __('webms::labels.add_sub_item') }}: {{ $parentLabel }}
    </p>
    <div class="grid gap-4 sm:grid-cols-3">
        <flux:field>
            <flux:label>{{ __('webms::labels.label') }} <span class="text-red-500">*</span></flux:label>
            <flux:input
                type="text"
                autofocus
                wire:model="newLabel"
            />
            <flux:error name="newLabel" />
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
        <div class="flex items-end gap-2 sm:col-start-3">
            <flux:button
                class="w-full"
                variant="primary"
                icon="plus"
                wire:click="addItem"
            >{{ __('webms::labels.add_item') }}</flux:button>
            <flux:button wire:click="cancelAddChild">{{ __('webms::labels.cancel') }}</flux:button>
        </div>
    </div>
</div>
