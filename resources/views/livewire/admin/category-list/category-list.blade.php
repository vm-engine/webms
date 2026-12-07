<div x-data="{ pageName: '{{ $this->title() }}' }">
    @include('webms::partials.breadcrumbs', ['breadcrumbs' => $this->breadcrumbs])

    <div class="space-y-6">
        <x-ui::filter-bar
            :placeholder="__('webms::labels.search')"
            :active="$this->hasActiveFilters()"
            :total="$this->categoryList->total()"
            search="q"
        >
            <x-ui::filter-field model="filterStatus" :label="__('webms::labels.status')">
                <x-ui::adv-select wire:model.live="filterStatus" :options="$this->statusOptions" :placeholder="__('webms::labels.status')" />
            </x-ui::filter-field>

            <x-slot:actions>
                @if ($this->section && $this->canManage($this->section, 'webms.article.category.create'))
                    <flux:button
                        variant="primary"
                        icon="plus"
                        :href="route('webms.admin.category.form', ['sectionId' => $sectionId])"
                        wire:navigate
                    >{{ __('webms::labels.add') }}</flux:button>
                @endif
            </x-slot:actions>
        </x-ui::filter-bar>

        <flux:card class="py-2!">
        <flux:table>
            <flux:table.columns>
                <flux:table.column>{{ __('webms::labels.title') }}</flux:table.column>
                <flux:table.column>{{ __('webms::labels.slug') }}</flux:table.column>
                <flux:table.column>{{ __('webms::labels.articles') }}</flux:table.column>
                <flux:table.column>{{ __('webms::labels.status') }}</flux:table.column>
                <flux:table.column align="end">{{ __('webms::labels.actions') }}</flux:table.column>
            </flux:table.columns>
            <flux:table.rows>
                @forelse ($this->categoryList as $i => $category)
                    <flux:table.row :key="'category-row-'.$category->id">
                        <flux:table.cell>{{ $category->title }}</flux:table.cell>
                        <flux:table.cell><code class="text-xs">/{{ $category->slug }}</code></flux:table.cell>
                        <flux:table.cell>{{ $category->articles_count }}</flux:table.cell>
                        <flux:table.cell>
                            <x-webms::status-badge :color="$category->status === 'published' ? 'success' : 'gray'">{{ __('webms::labels.status_'.$category->status) }}</x-webms::status-badge>
                        </flux:table.cell>
                        <flux:table.cell>
                            <div class="flex justify-end gap-1 max-sm:gap-3">
                                @if ($this->canManage($category, 'webms.article.category.update'))
                                    <x-webms::row-link
                                        :label="__('webms::labels.edit')"
                                        :href="route('webms.admin.category.edit', ['sectionId' => $sectionId, 'id' => $category->id])"
                                    />
                                @endif
                                @if ($this->canManage($category, 'webms.article.category.delete'))
                                    <x-ui::confirm-button
                                        method="delete"
                                        :token="$category->delete_token"
                                        :label="__('webms::labels.delete')"
                                        :title="__('webms::labels.delete_category_title')"
                                        :message="__('webms::labels.delete_category_message', ['title' => $category->title])"
                                        :confirm-text="__('webms::labels.yes_delete')"
                                    />
                                @endif
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell
                            colspan="5"
                        >
                            <x-webms::empty-list :title="__('webms::labels.empty_categories')" :filtered="$this->hasActiveFilters()">
                                @if ($this->section && $this->canManage($this->section, 'webms.article.category.create'))
                                    <flux:button
                                        variant="primary"
                                        icon="plus"
                                        :href="route('webms.admin.category.form', ['sectionId' => $sectionId])"
                                        wire:navigate
                                    >{{ __('webms::labels.add_category') }}</flux:button>
                                @endif
                            </x-webms::empty-list>
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>

        <x-webms::list-footer :paginator="$this->categoryList" />
        </flux:card>
    </div>

</div>
