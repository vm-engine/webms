<div x-data="{ pageName: '{{ $this->title() }}' }">
    @include('webms::partials.breadcrumbs', ['breadcrumbs' => $this->breadcrumbs])

    <x-webms::ui.confirm-dialog />

    <div class="dark:bg-white/3 rounded-2xl border border-gray-200 bg-white dark:border-gray-800">
        <div class="flex flex-wrap justify-between gap-3 px-5 py-4 sm:px-6">
            <h3 class="my-auto text-base font-medium text-gray-800 dark:text-white/90">{{ __('webms::builder.list') }}</h3>
            <div class="flex gap-3">
                @webmsCan('webms.builder.create')
                <a
                    class="btn primary"
                    href="{{ route('webms.admin.builder.form') }}"
                    wire:navigate
                >
                    <span class="ph ph-plus"></span> {{ __('webms::builder.add') }}
                </a>
                @endwebmsCan
                <x-webms::ui.search-box
                    placeholder="{{ __('webms::labels.search') }}"
                    wire:model.live.debounce="q"
                />
            </div>
        </div>

        <div class="max-w-full overflow-x-auto border-t border-gray-100 dark:border-gray-800">
            <table class="datatable min-w-full">
                <thead>
                    <tr>
                        <th>
                            <p>{{ __('webms::labels.title') }}</p>
                        </th>
                        <th>
                            <p>{{ __('webms::labels.slug') }}</p>
                        </th>
                        <th>
                            <p>{{ __('webms::builder.template') }}</p>
                        </th>
                        <th>
                            <p>{{ __('webms::builder.status') }}</p>
                        </th>
                        <th class="datatable-col-actions">
                            <p>{{ __('webms::labels.actions') }}</p>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($this->pages as $page)
                        <tr wire:key="builder-page-{{ $page->id }}">
                            <td>{{ $page->title }}</td>
                            <td><code class="text-xs">/{{ $page->slug }}</code></td>
                            <td>{{ $page->template }}</td>
                            <td>
                                <x-webms::ui.badge :color="$page->status === 'published' ? 'success' : 'gray'">
                                    {{ __('webms::builder.status_' . $page->status) }}
                                </x-webms::ui.badge>
                                @if ($page->status === 'published' && $page->hasUnpublishedChanges())
                                    <x-webms::ui.badge
                                        color="warning">{{ __('webms::builder.unpublished_changes') }}</x-webms::ui.badge>
                                @endif
                            </td>
                            <td>
                                <div class="text-center">
                                    @webmsCan('webms.builder.update')
                                    <a
                                        class="btn-icon primary has-tooltip group"
                                        href="{{ route('webms.admin.builder.editor', ['id' => $page->id]) }}"
                                    >
                                        <span class="ph ph-layout"></span>
                                        <span class="tooltip">{{ __('webms::builder.open_builder') }}</span>
                                    </a>
                                    <a
                                        class="btn-icon warning has-tooltip group"
                                        href="{{ route('webms.admin.builder.form', ['id' => $page->id]) }}"
                                        wire:navigate
                                    >
                                        <span class="ph ph-pencil-simple"></span>
                                        <span class="tooltip">{{ __('webms::labels.edit') }}</span>
                                    </a>
                                    @endwebmsCan
                                    @webmsCan('webms.builder.delete')
                                    <button
                                        class="btn-icon danger has-tooltip group"
                                        type="button"
                                        data-token="{{ $page->delete_token }}"
                                        @click="$dispatch('webms-confirm', {
                                            title: '{{ __('webms::builder.delete_title') }}',
                                            message: '{{ __('webms::builder.delete_message', ['name' => addslashes($page->title)]) }}',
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
                                    @endwebmsCan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td
                                class="py-8 text-center text-gray-400"
                                colspan="5"
                            >
                                {{ __('webms::labels.no_data') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="flex gap-2 border-t border-gray-100 p-3 dark:border-gray-800">
            <div class="pagination-container flex-1">{{ $this->pages->links() }}</div>
        </div>
    </div>
</div>
