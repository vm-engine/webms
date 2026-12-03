<div x-data="{ pageName: '{{ $this->title() }}' }">
    @include('webms::partials.breadcrumbs', ['breadcrumbs' => $this->breadcrumbs])

    <flux:card class="space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <flux:heading size="lg">{{ __('webms::labels.page_list') }}</flux:heading>
            <div class="flex w-full flex-wrap items-center gap-2 sm:w-auto">
                <flux:input
                    class="sm:w-64"
                    icon="magnifying-glass"
                    clearable
                    :placeholder="__('webms::labels.search')"
                    wire:model.live.debounce="q"
                />
                <flux:modal.trigger name="page-filters">
                    <flux:button
                        icon="funnel"
                        :aria-label="__('webms::labels.advanced_filter')"
                    />
                </flux:modal.trigger>
                @webmsCan('webms.page.create')
                    <flux:button
                        variant="primary"
                        icon="plus"
                        :href="route('webms.admin.page.form')"
                        wire:navigate
                    >{{ __('webms::labels.add') }}</flux:button>
                @endwebmsCan
            </div>
        </div>

        <flux:table>
            <flux:table.columns>
                <flux:table.column>{{ __('webms::labels.title') }}</flux:table.column>
                <flux:table.column>{{ __('webms::labels.slug') }}</flux:table.column>
                <flux:table.column>{{ __('webms::labels.status') }}</flux:table.column>
                <flux:table.column align="end">{{ __('webms::labels.actions') }}</flux:table.column>
            </flux:table.columns>
            <flux:table.rows
                :key="'page-rows-'.($this->isSearching ? 'search' : 'tree')"
                :x-data="$this->isSearching ? null : 'cmsSortablePageTree()'"
            >
                @forelse ($this->pageList as $root)
                    @include('webms::livewire.admin.partials._page-row', ['page' => $root, 'depth' => 0, 'group' => $this->isSearching ? null : 'root'])
                    @unless ($this->isSearching)
                        @foreach ($root->children as $child)
                            @include('webms::livewire.admin.partials._page-row', ['page' => $child, 'depth' => 1, 'group' => $root->id])
                            @foreach ($child->children as $grandchild)
                                @include('webms::livewire.admin.partials._page-row', ['page' => $grandchild, 'depth' => 2, 'group' => $child->id])
                            @endforeach
                        @endforeach
                    @endunless
                @empty
                    <flux:table.row>
                        <flux:table.cell
                            class="py-8 text-center text-zinc-400"
                            colspan="4"
                        >{{ __('webms::labels.no_data') }}</flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </flux:card>

    <flux:modal
        name="page-filters"
        flyout
        class="w-80"
    >
        <div class="space-y-6">
            <flux:heading size="lg">{{ __('webms::labels.advanced_filter') }}</flux:heading>
            <flux:field>
                <flux:label>{{ __('webms::labels.status') }}</flux:label>
                <x-ui::adv-select
                    wire:model.live="filterStatus"
                    :options="$this->statusOptions"
                />
            </flux:field>
        </div>
    </flux:modal>
</div>

<script nonce="{{ csp_nonce() }}">
    (() => {
        const register = () => {
            // One Sortable for the whole tree; rows only move within their sibling group
            // (data-sort-group = parent id or "root"), so a page never changes parent.
            Alpine.data('cmsSortablePageTree', () => ({
                init() {
                    new Sortable(this.$el, {
                        animation: 150,
                        handle: '.drag-handle',
                        draggable: 'tr[data-sort-group]',
                        onMove: (evt) => evt.related.dataset.sortGroup === evt.dragged.dataset.sortGroup,
                        onEnd: (evt) => {
                            if (evt.oldIndex === evt.newIndex) {
                                return;
                            }
                            const group = evt.item.dataset.sortGroup;
                            const ids = Array.from(this.$el.querySelectorAll(`tr[data-sort-group="${group}"]`))
                                .map(el => parseInt(el.dataset.pageId));
                            this.$wire.updateOrder(group === 'root' ? null : parseInt(group), ids);
                        }
                    });
                }
            }));
        };
        document.addEventListener('alpine:init', register);
        if (window.Alpine) {
            register();
        }
    })();
</script>
