<div class="flex gap-2">
    @webmsCan('webms.menu.update')
    @if ($canAddSub)
        <button
            class="btn xs secondary"
            type="button"
            wire:click="startAddChild({{ $itemId }})"
            title="{{ __('webms::labels.add_sub_item') }}"
        >
            <span class="ph ph-plus-circle"></span>
        </button>
    @endif
    <button
        class="btn xs secondary"
        type="button"
        wire:click="startEdit({{ $itemId }})"
    >
        <span class="ph ph-note-pencil"></span>
    </button>
    @endwebmsCan
    @webmsCan('webms.menu.delete')
    <button
        class="btn xs danger"
        type="button"
        data-title="{{ __('webms::labels.delete_item_title') }}"
        data-message="{{ __('webms::labels.delete_item_confirm') }}"
        data-confirm="{{ __('webms::labels.yes_delete') }}"
        data-component="{{ $this->getId() }}"
        @click="$dispatch('webms-confirm', {
            title: $el.dataset.title,
            message: $el.dataset.message,
            confirmText: $el.dataset.confirm,
            confirmColor: 'danger',
            icon: 'ph ph-trash',
            wireMethod: 'deleteItem',
            wireParams: ['{{ $itemToken }}'],
            wireComponent: $el.dataset.component
        })"
    >
        <span class="ph ph-trash"></span>
    </button>
    @endwebmsCan
</div>
