<div x-data="{ pageName: '{{ $this->title() }}', drawerOpen: false }">
    @include('webms::partials.breadcrumbs', ['breadcrumbs' => $this->breadcrumbs])

    <x-webms::ui.confirm-dialog />

    <div class="space-y-5 sm:space-y-6">
        <x-webms::ui.panel :title="__('webms::labels.article_list')">
            <x-slot:toolbar>
                @if ($sectionId)
                    @if ($this->section && $this->canManage($this->section, 'webms.article.create'))
                    <a
                        class="btn primary w-full justify-center sm:w-auto"
                        href="{{ route('webms.admin.section.article.form', ['sectionId' => $sectionId]) }}"
                        wire:navigate
                    >
                        <span class="ph ph-plus"></span> {{ __('webms::labels.add') }}
                    </a>
                    @endif
                @endif
                <x-webms::ui.search-box
                    :placeholder="__('webms::labels.search')"
                    wire:model.live.debounce="q"
                >
                    <x-slot:trailing>
                        <button
                            type="button"
                            class="btn"
                            @click="drawerOpen = true"
                        >
                            <span class="ph ph-funnel"></span>
                        </button>
                    </x-slot:trailing>
                </x-webms::ui.search-box>
            </x-slot:toolbar>

            <div class="webms-panel-body max-w-full overflow-x-auto">
                <table class="datatable min-w-full">
                    <thead>
                        <tr>
                            <th>
                                <p>No.</p>
                            </th>
                            <th class="sortable">
                                <div>
                                    <p>{{ __('webms::labels.title') }}</p>
                                    <a
                                        href="#"
                                        wire:click.prevent="sortData('title')"
                                    >
                                        <span
                                            class="{{ $sort !== 'title' ? 'ph ph-arrows-down-up' : ($sortDirection === 'asc' ? 'ph ph-sort-ascending' : 'ph ph-sort-descending') }}"
                                        ></span>
                                    </a>
                                </div>
                            </th>
                            @if (!$sectionId)
                                <th>
                                    <p>{{ __('webms::labels.section') }}</p>
                                </th>
                            @endif
                            <th>
                                <p>{{ __('webms::labels.category') }}</p>
                            </th>
                            <th>
                                <p>{{ __('webms::labels.status') }}</p>
                            </th>
                            <th>
                                <p>{{ __('webms::labels.featured') }}</p>
                            </th>
                            <th class="sortable">
                                <div>
                                    <p>{{ __('webms::labels.created_at') }}</p>
                                    <a
                                        href="#"
                                        wire:click.prevent="sortData('created_at')"
                                    >
                                        <span
                                            class="{{ $sort !== 'created_at' ? 'ph ph-arrows-down-up' : ($sortDirection === 'asc' ? 'ph ph-sort-ascending' : 'ph ph-sort-descending') }}"
                                        ></span>
                                    </a>
                                </div>
                            </th>
                            <th>
                                <p>{{ __('webms::labels.actions') }}</p>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($this->articleList as $i => $article)
                            <tr>
                                <td>{{ $this->articleList->firstItem() + $i }}</td>
                                <td>
                                    <div class="font-medium">{{ $article->title }}<x-webms::locale-badges :model="$article" /></div>
                                    @if ($article->read_time > 0)
                                        <div class="text-xs text-gray-400">{{ $article->read_time }} min read</div>
                                    @endif
                                </td>
                                @if (!$sectionId)
                                    <td>{{ $article->section->title }}</td>
                                @endif
                                <td>{{ $article->category?->title ?? '-' }}</td>
                                <td>
                                    <x-webms::ui.badge
                                        :color="$article->status->value === 'published'
                                            ? 'success'
                                            : ($article->status->value === 'scheduled'
                                                ? 'warning'
                                                : 'gray')"
                                    >
                                        {{ $article->status->label() }}
                                    </x-webms::ui.badge>
                                </td>
                                <td>
                                    @if ($article->is_featured)
                                        <span class="ph ph-star text-yellow-500"></span>
                                    @endif
                                </td>
                                <td>{{ $article->created_at->format('d M Y') }}</td>
                                <td>
                                    <div class="text-center">
                                        @if ($this->canManage($article, 'webms.article.update'))
                                        <a
                                            class="btn-icon warning has-tooltip group"
                                            href="{{ route('webms.admin.section.article.edit', ['sectionId' => $article->section_id, 'id' => $article->id]) }}"
                                            wire:navigate
                                        >
                                            <span class="ph ph-pencil-simple"></span>
                                            <span class="tooltip">{{ __('webms::labels.edit') }}</span>
                                        </a>
                                        @endif
                                        @if ($this->canManage($article, 'webms.article.delete'))
                                        <button
                                            class="btn-icon danger has-tooltip group"
                                            data-token="{{ $article->delete_token }}"
                                            type="button"
                                            @click="$dispatch('webms-confirm', {
                                            title: '{{ __('webms::labels.delete_article_title') }}',
                                            message: '{{ __('webms::labels.delete_article_message', ['title' => addslashes($article->title)]) }}',
                                            confirmText: '{{ __('webms::labels.yes_delete') }}',
                                            confirmColor: 'danger',
                                            icon: 'ph ph-trash',
                                            wireMethod: 'delete',
                                            wireParams: [$el.dataset.token],
                                            wireComponent: '{{ $this->getId() }}'
                                        })"
                                        >
                                            <span class="ph ph-trash"></span>
                                            <span class="tooltip">{{ __('webms::labels.delete') }}</span>
                                        </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td
                                    colspan="{{ $sectionId ? 7 : 8 }}"
                                    class="text-center py-8 text-gray-400"
                                >{{ __('webms::labels.no_data') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="webms-panel-body">
                <div class="webms-per-page-selector">
                    <div class="flex-none p-1">
                        <select
                            class="webms-per-page-select"
                            wire:model.live="limit"
                        >
                            <option value="10">10</option>
                            <option value="15">15</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                        </select>
                    </div>
                    <div class="pagination-container flex-1">{{ $this->articleList->links() }}</div>
                </div>
            </div>
        </x-webms::ui.panel>
    </div>

<x-webms::ui.drawer icon="ph ph-funnel" :title="__('webms::labels.advanced_filter')">
    @if (!$sectionId)
        <div class="mb-6">
            <label class="mb-2 block text-sm font-medium">{{ __('webms::labels.section') }}</label>
            <x-webms::ui.adv-select
                wire-model="filterSection"
                :live="true"
                :options="$this->sectionOptions"
            />
        </div>
    @endif
    <div class="mb-6">
        <label class="mb-2 block text-sm font-medium">{{ __('webms::labels.category') }}</label>
        <x-webms::ui.adv-select
            wire-model="filterCategory"
            :live="true"
            :options="$this->categoryOptions"
        />
    </div>
    <div class="mb-6">
        <label class="mb-2 block text-sm font-medium">{{ __('webms::labels.status') }}</label>
        <x-webms::ui.adv-select
            wire-model="filterStatus"
            :live="true"
            :options="$this->statusOptions"
        />
    </div>
</x-webms::ui.drawer>
</div>
