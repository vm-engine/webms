<div x-data="{ pageName: '{{ $this->title() }}' }">
    @include('webms::partials.breadcrumbs', ['breadcrumbs' => $this->breadcrumbs])

    <div class="space-y-6">
        <x-ui::filter-bar
            :placeholder="__('webms::labels.search')"
            :active="$this->hasActiveFilters()"
            :total="$this->articleList->total()"
            search="q"
        >
            @unless ($sectionId)
                <x-ui::filter-field model="filterSection" :label="__('webms::labels.section')">
                    <x-ui::adv-select wire:model.live="filterSection" :options="$this->sectionOptions" :placeholder="__('webms::labels.section')" />
                </x-ui::filter-field>
            @endunless
            <x-ui::filter-field model="filterCategory" :label="__('webms::labels.category')">
                <x-ui::adv-select wire:model.live="filterCategory" :options="$this->categoryOptions" :placeholder="__('webms::labels.category')" />
            </x-ui::filter-field>
            <x-ui::filter-field model="filterStatus" :label="__('webms::labels.status')">
                <x-ui::adv-select wire:model.live="filterStatus" :options="$this->statusOptions" :placeholder="__('webms::labels.status')" />
            </x-ui::filter-field>

            <x-slot:actions>
                @if ($sectionId && $this->section && $this->canManage($this->section, 'webms.article.create'))
                    <flux:button
                        variant="primary"
                        icon="plus"
                        :href="route('webms.admin.section.article.form', ['sectionId' => $sectionId])"
                        wire:navigate
                    >{{ __('webms::labels.add') }}</flux:button>
                @endif
            </x-slot:actions>
        </x-ui::filter-bar>

        <flux:card class="py-2!">
        <flux:table>
            <flux:table.columns>
                <flux:table.column
                    sortable
                    :sorted="$sort === 'title'"
                    :direction="$sortDirection"
                    wire:click="sortData('title')"
                >{{ __('webms::labels.title') }}</flux:table.column>
                @unless ($sectionId)
                    <flux:table.column>{{ __('webms::labels.section') }}</flux:table.column>
                @endunless
                <flux:table.column>{{ __('webms::labels.status') }}</flux:table.column>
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
                        <flux:table.cell class="whitespace-normal">
                            <div class="font-medium">
                                @if ($article->is_featured)
                                    <flux:icon.star
                                        variant="solid"
                                        class="inline size-4 align-text-bottom text-amber-500"
                                        role="img"
                                        aria-hidden="false"
                                        aria-label="{{ __('webms::labels.featured') }}"
                                    />
                                @endif
                                {{ $article->title }}<x-webms::locale-badges :model="$article" />
                            </div>
                            <div class="text-xs text-zinc-400">
                                {{ collect([$article->category?->title, $article->read_time > 0 ? __('webms::labels.min_read', ['minutes' => $article->read_time]) : null])->filter()->implode(' · ') }}
                            </div>
                        </flux:table.cell>
                        @unless ($sectionId)
                            <flux:table.cell>{{ $article->section->title }}</flux:table.cell>
                        @endunless
                        <flux:table.cell>
                            <x-webms::status-badge :color="match ($article->status->value) { 'published' => 'success', 'scheduled' => 'warning', default => 'gray' }">{{ $article->status->label() }}</x-webms::status-badge>
                        </flux:table.cell>
                        <flux:table.cell>{{ $article->created_at->format('d M Y') }}</flux:table.cell>
                        <flux:table.cell>
                            <div class="flex justify-end gap-1 max-sm:gap-3">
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
                            colspan="{{ $sectionId ? 4 : 5 }}"
                        >
                            <x-webms::empty-list :title="__('webms::labels.empty_articles')" :filtered="$this->hasActiveFilters()">
                                @if ($sectionId && $this->section && $this->canManage($this->section, 'webms.article.create'))
                                    <flux:button
                                        variant="primary"
                                        icon="plus"
                                        :href="route('webms.admin.section.article.form', ['sectionId' => $sectionId])"
                                        wire:navigate
                                    >{{ __('webms::labels.add_article') }}</flux:button>
                                @endif
                            </x-webms::empty-list>
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>

        <x-webms::list-footer :paginator="$this->articleList" />
        </flux:card>
    </div>

</div>
