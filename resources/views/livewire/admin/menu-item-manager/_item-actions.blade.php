<div class="flex items-center gap-1">
    @webmsCan('webms.menu.update')
        @if ($canAddSub)
            <flux:tooltip :content="__('webms::labels.add_sub_item')">
                <flux:button
                    size="sm"
                    variant="ghost"
                    square
                    icon="plus-circle"
                    :aria-label="__('webms::labels.add_sub_item')"
                    wire:click="startAddChild({{ $itemId }})"
                />
            </flux:tooltip>
        @endif
        <flux:tooltip :content="__('webms::labels.edit')">
            <flux:button
                size="sm"
                variant="ghost"
                square
                icon="pencil-square"
                :aria-label="__('webms::labels.edit')"
                wire:click="startEdit({{ $itemId }})"
            />
        </flux:tooltip>
    @endwebmsCan
    @webmsCan('webms.menu.delete')
        <x-ui::confirm-button
            method="deleteItem"
            :token="$itemToken"
            :label="__('webms::labels.delete')"
            :title="__('webms::labels.delete_item_title')"
            :message="__('webms::labels.delete_item_confirm')"
            :confirm-text="__('webms::labels.yes_delete')"
        />
    @endwebmsCan
</div>
