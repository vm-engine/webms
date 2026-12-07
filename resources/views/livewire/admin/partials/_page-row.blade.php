{{-- One page row. $depth: 0 root, 1 child, 2 grandchild (no "add child"); $group: sibling sort group (null while searching). --}}
<flux:table.row
    :key="'page-row-'.$page->id"
    :data-page-id="$group !== null ? $page->id : null"
    :data-sort-group="$group"
>
    <flux:table.cell>
        <span
            class="flex items-center gap-1.5"
            style="padding-inline-start: {{ $depth * 1.25 }}rem"
        >
            @if ($group !== null && ($this->sortableGroups[$group] ?? false))
                <span
                    class="drag-handle cursor-grab text-zinc-400"
                    @if ($depth === 0) data-root-handle @endif
                ><flux:icon.bars-3 class="size-4" /></span>
            @endif
            @if ($depth > 0)
                <flux:icon.arrow-turn-down-right class="size-4 text-zinc-400" />
            @endif
            <span @class(['font-medium' => $depth === 0, 'text-zinc-500' => $depth > 0])>{{ $page->title }}</span>
            <x-webms::locale-badges :model="$page" />
        </span>
    </flux:table.cell>
    <flux:table.cell><code class="text-xs">/{{ ltrim($page->full_slug, '/') }}</code></flux:table.cell>
    <flux:table.cell><x-webms::status-badge :color="$this->statusColor($page->status)">{{ __('webms::labels.status_'.$page->status) }}</x-webms::status-badge></flux:table.cell>
    <flux:table.cell>
        <div class="flex justify-end gap-1 max-sm:gap-3">
            @if ($depth < 2 && $this->canManage($page, 'webms.page.create') && $page->acceptsChildrenFromCurrentUser())
                <flux:tooltip :content="__('webms::labels.add_child_page')">
                    <flux:button
                        size="sm"
                        variant="ghost"
                        square
                        icon="plus"
                        :aria-label="__('webms::labels.add_child_page')"
                        :href="route('webms.admin.page.form', ['parentId' => $page->id])"
                        wire:navigate
                    />
                </flux:tooltip>
            @endif
            @if ($this->canManage($page, 'webms.page.update'))
                <flux:tooltip :content="__('webms::labels.edit')">
                    <flux:button
                        size="sm"
                        variant="ghost"
                        square
                        icon="pencil-square"
                        :aria-label="__('webms::labels.edit')"
                        :href="route('webms.admin.page.form', ['id' => $page->id])"
                        wire:navigate
                    />
                </flux:tooltip>
            @endif
            @if ($this->canManage($page, 'webms.page.delete'))
                <x-ui::confirm-button
                    method="delete"
                    :token="$page->delete_token"
                    :label="__('webms::labels.delete')"
                    :title="__('webms::labels.delete_page_title')"
                    :message="__('webms::labels.delete_page_message', ['title' => $page->title])"
                    :confirm-text="__('webms::labels.yes_delete')"
                />
            @endif
        </div>
    </flux:table.cell>
</flux:table.row>
