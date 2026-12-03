<div x-data="{ pageName: '{{ $this->title() }}' }">
    @include('webms::partials.breadcrumbs', ['breadcrumbs' => $this->breadcrumbs])

    <flux:card class="space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <flux:heading size="lg">{{ __('webms::labels.category_list') }}</flux:heading>
            <div class="flex w-full flex-wrap items-center gap-2 sm:w-auto">
                <flux:input
                    class="sm:w-64"
                    icon="magnifying-glass"
                    clearable
                    :placeholder="__('webms::labels.search')"
                    wire:model.live.debounce="q"
                />
                <flux:modal.trigger name="category-filters">
                    <flux:button
                        icon="funnel"
                        :aria-label="__('webms::labels.advanced_filter')"
                    />
                </flux:modal.trigger>
                @if ($this->section && $this->canManage($this->section, 'webms.article.category.create'))
                    <flux:button
                        variant="primary"
                        icon="plus"
                        :href="route('webms.admin.category.form', ['sectionId' => $sectionId])"
                        wire:navigate
                    >{{ __('webms::labels.add') }}</flux:button>
                @endif
            </div>
        </div>

        <flux:table>
            <flux:table.columns>
                <flux:table.column>No.</flux:table.column>
                <flux:table.column>{{ __('webms::labels.title') }}</flux:table.column>
                <flux:table.column>{{ __('webms::labels.slug') }}</flux:table.column>
                <flux:table.column>{{ __('webms::labels.articles') }}</flux:table.column>
                <flux:table.column>{{ __('webms::labels.status') }}</flux:table.column>
                <flux:table.column align="end">{{ __('webms::labels.actions') }}</flux:table.column>
            </flux:table.columns>
            <flux:table.rows>
                @forelse ($this->categoryList as $i => $category)
                    <flux:table.row :key="'category-row-'.$category->id">
                        <flux:table.cell>{{ $this->categoryList->firstItem() + $i }}</flux:table.cell>
                        <flux:table.cell>{{ $category->title }}</flux:table.cell>
                        <flux:table.cell><code class="text-xs">{{ $category->slug }}</code></flux:table.cell>
                        <flux:table.cell>{{ $category->articles_count }}</flux:table.cell>
                        <flux:table.cell>
                            <x-webms::status-badge :color="$category->status === 'published' ? 'success' : 'gray'">{{ ucfirst($category->status) }}</x-webms::status-badge>
                        </flux:table.cell>
                        <flux:table.cell>
                            <div class="flex justify-end gap-1">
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
                            class="py-8 text-center text-zinc-400"
                            colspan="6"
                        >{{ __('webms::labels.no_data') }}</flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>

        <x-webms::list-footer :paginator="$this->categoryList" />
    </flux:card>

    <flux:modal
        name="category-filters"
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
