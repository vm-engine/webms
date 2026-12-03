<div x-data="{ pageName: '{{ $this->title() }}' }">
    @include('webms::partials.breadcrumbs', ['breadcrumbs' => $this->breadcrumbs])

    <flux:card class="space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <flux:heading size="lg">{{ __('webms::labels.article_list') }}</flux:heading>
            <div class="flex w-full flex-wrap items-center gap-2 sm:w-auto">
                <flux:input
                    class="sm:w-64"
                    icon="magnifying-glass"
                    clearable
                    :placeholder="__('webms::labels.search')"
                    wire:model.live.debounce="q"
                />
                <flux:modal.trigger name="article-filters">
                    <flux:button
                        icon="funnel"
                        :aria-label="__('webms::labels.advanced_filter')"
                    />
                </flux:modal.trigger>
                @if ($sectionId && $this->section && $this->canManage($this->section, 'webms.article.create'))
                    <flux:button
                        variant="primary"
                        icon="plus"
                        :href="route('webms.admin.section.article.form', ['sectionId' => $sectionId])"
                        wire:navigate
                    >{{ __('webms::labels.add') }}</flux:button>
                @endif
            </div>
        </div>

        <flux:table>
            <flux:table.columns>
                <flux:table.column>No.</flux:table.column>
                <flux:table.column
                    sortable
                    :sorted="$sort === 'title'"
                    :direction="$sortDirection"
                    wire:click="sortData('title')"
                >{{ __('webms::labels.title') }}</flux:table.column>
                @unless ($sectionId)
                    <flux:table.column>{{ __('webms::labels.section') }}</flux:table.column>
                @endunless
                <flux:table.column>{{ __('webms::labels.category') }}</flux:table.column>
                <flux:table.column>{{ __('webms::labels.status') }}</flux:table.column>
                <flux:table.column>{{ __('webms::labels.featured') }}</flux:table.column>
                <flux:table.column
                    sortable
                    :sorted="$sort === 'created_at'"
                    :direction="$sortDirection"
                    wire:click="sortData('created_at')"
                >{{ __('webms::labels.created_at') }}</flux:table.column>
                <flux:table.column align="end">{{ __('webms::labels.actions') }}</flux:table.column>
            </flux:table.columns>
            <flux:table.rows>
                @forelse ($this->articleList as $i => $article)
                    <flux:table.row :key="'article-row-'.$article->id">
                        <flux:table.cell>{{ $this->articleList->firstItem() + $i }}</flux:table.cell>
                        <flux:table.cell>
                            <div class="font-medium">{{ $article->title }}<x-webms::locale-badges :model="$article" /></div>
                            @if ($article->read_time > 0)
                                <div class="text-xs text-zinc-400">{{ $article->read_time }} min read</div>
                            @endif
                        </flux:table.cell>
                        @unless ($sectionId)
                            <flux:table.cell>{{ $article->section->title }}</flux:table.cell>
                        @endunless
                        <flux:table.cell>{{ $article->category?->title ?? '-' }}</flux:table.cell>
                        <flux:table.cell>
                            <x-webms::status-badge :color="match ($article->status->value) { 'published' => 'success', 'scheduled' => 'warning', default => 'gray' }">{{ $article->status->label() }}</x-webms::status-badge>
                        </flux:table.cell>
                        <flux:table.cell>
                            @if ($article->is_featured)
                                <flux:icon.star
                                    variant="solid"
                                    class="size-4 text-amber-500"
                                />
                            @endif
                        </flux:table.cell>
                        <flux:table.cell>{{ $article->created_at->format('d M Y') }}</flux:table.cell>
                        <flux:table.cell>
                            <div class="flex justify-end gap-1">
                                @if ($this->canManage($article, 'webms.article.update'))
                                    <x-webms::row-link
                                        :label="__('webms::labels.edit')"
                                        :href="route('webms.admin.section.article.edit', ['sectionId' => $article->section_id, 'id' => $article->id])"
                                    />
                                @endif
                                @if ($this->canManage($article, 'webms.article.delete'))
                                    <x-ui::confirm-button
                                        method="delete"
                                        :token="$article->delete_token"
                                        :label="__('webms::labels.delete')"
                                        :title="__('webms::labels.delete_article_title')"
                                        :message="__('webms::labels.delete_article_message', ['title' => $article->title])"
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
                            colspan="{{ $sectionId ? 7 : 8 }}"
                        >{{ __('webms::labels.no_data') }}</flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>

        <x-webms::list-footer :paginator="$this->articleList" />
    </flux:card>

    <flux:modal
        name="article-filters"
        flyout
        class="w-80"
    >
        <div class="space-y-6">
            <flux:heading size="lg">{{ __('webms::labels.advanced_filter') }}</flux:heading>
            @unless ($sectionId)
                <flux:field>
                    <flux:label>{{ __('webms::labels.section') }}</flux:label>
                    <x-ui::adv-select
                        wire:model.live="filterSection"
                        :options="$this->sectionOptions"
                    />
                </flux:field>
            @endunless
            <flux:field>
                <flux:label>{{ __('webms::labels.category') }}</flux:label>
                <x-ui::adv-select
                    wire:model.live="filterCategory"
                    :options="$this->categoryOptions"
                />
            </flux:field>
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
