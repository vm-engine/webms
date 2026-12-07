<div x-data="{ pageName: '{{ $this->title() }}' }">
    @include('webms::partials.breadcrumbs', ['breadcrumbs' => $this->breadcrumbs])

    <div class="space-y-6">
        <x-ui::filter-bar
            :placeholder="__('webms::labels.search')"
            :active="$this->hasActiveFilters()"
            search="q"
        >
            <x-ui::filter-field model="filterStatus" :label="__('webms::labels.status')">
                <x-ui::adv-select wire:model.live="filterStatus" :options="$this->statusOptions" :placeholder="__('webms::labels.status')" />
            </x-ui::filter-field>

            <x-slot:actions>
                @webmsCan('webms.page.create')
                    <flux:button
                        variant="primary"
                        icon="plus"
                        :href="route('webms.admin.page.form')"
                        wire:navigate
                    >{{ __('webms::labels.add') }}</flux:button>
                @endwebmsCan
            </x-slot:actions>
        </x-ui::filter-bar>

        @unless ($this->isSearching)
            <flux:text size="sm">{{ __('webms::labels.drag_to_sort') }}</flux:text>
        @endunless

        <flux:card class="py-2!">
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
                            colspan="4"
                        >
                            <x-webms::empty-list :title="__('webms::labels.empty_pages')" :filtered="$this->hasActiveFilters()">
                                @webmsCan('webms.page.create')
                                    <flux:button
                                        variant="primary"
                                        icon="plus"
                                        :href="route('webms.admin.page.form')"
                                        wire:navigate
                                    >{{ __('webms::labels.add_page') }}</flux:button>
                                @endwebmsCan
                            </x-webms::empty-list>
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
        </flux:card>
    </div>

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
