<div x-data="{ pageName: '{{ $this->title() }}', drawerOpen: false }">
    @include('webms::partials.breadcrumbs', ['breadcrumbs' => $this->breadcrumbs])

    <x-webms::ui.confirm-dialog />

    <div class="space-y-5 sm:space-y-6">
        <x-webms::ui.panel :title="__('webms::labels.download_list')">
            <x-slot:toolbar>
                @webmsCan('webms.download.category.create')
                <a
                    class="btn primary w-full justify-center sm:w-auto"
                    href="{{ route('webms.admin.download.form') }}"
                    wire:navigate
                >
                    <span class="ph ph-plus"></span> {{ __('webms::labels.add') }}
                </a>
                @endwebmsCan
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
                            <th>
                                <p>{{ __('webms::labels.title') }}</p>
                            </th>
                            <th>
                                <p>{{ __('webms::access.visibility') }}</p>
                            </th>
                            <th>
                                <p>{{ __('webms::labels.files') }}</p>
                            </th>
                            <th>
                                <p>{{ __('webms::labels.status') }}</p>
                            </th>
                            <th>
                                <p>{{ __('webms::labels.actions') }}</p>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($this->downloadList as $i => $download)
                            <tr>
                                <td>{{ $this->downloadList->firstItem() + $i }}</td>
                                <td>{{ $download->title }}</td>
                                <td>
                                    <x-webms::ui.badge :color="$download->visibility->value !== 'public' ? 'warning' : 'gray'">
                                        <span
                                            class="{{ $download->visibility->value !== 'public' ? 'ph ph-lock' : 'ph ph-lock-open' }} mr-1 text-[10px]"
                                        ></span>
                                        {{ $download->visibility->label() }}
                                    </x-webms::ui.badge>
                                </td>
                                <td>{{ $download->files_count }}</td>
                                <td>
                                    <x-webms::ui.badge :color="$download->status === 'active' ? 'success' : 'gray'">
                                        {{ ucfirst($download->status) }}
                                    </x-webms::ui.badge>
                                </td>
                                <td>
                                    <div class="text-center">
                                        @if ($this->canManage($download, 'webms.download.category.update'))
                                        <a
                                            class="btn-icon warning has-tooltip group"
                                            href="{{ route('webms.admin.download.form', ['id' => $download->id]) }}"
                                            wire:navigate
                                        >
                                            <span class="ph ph-pencil-simple"></span>
                                            <span class="tooltip">{{ __('webms::labels.edit') }}</span>
                                        </a>
                                        @endif
                                        @webmsCan('webms.download.file.read|webms.download.file.update')
                                        <a
                                            class="btn-icon info has-tooltip group"
                                            href="{{ route('webms.admin.download.files', ['downloadId' => $download->id]) }}"
                                            wire:navigate
                                        >
                                            <span class="ph ph-folder-open"></span>
                                            <span class="tooltip">{{ __('webms::labels.manage_files') }}</span>
                                        </a>
                                        @endwebmsCan
                                        @if ($this->canManage($download, 'webms.download.category.delete'))
                                        <button
                                            class="btn-icon danger has-tooltip group"
                                            data-token="{{ $download->delete_token }}"
                                            type="button"
                                            @click="$dispatch('webms-confirm', {
                                            title: '{{ __('webms::labels.delete_download_title') }}',
                                            message: '{{ __('webms::labels.delete_download_message', ['title' => addslashes($download->title)]) }}',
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
                                    colspan="6"
                                    class="text-center py-8 text-gray-400"
                                >{{ __('webms::labels.no_downloads') }}</td>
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
                        </select>
                    </div>
                    <div class="pagination-container flex-1">{{ $this->downloadList->links() }}</div>
                </div>
            </div>
        </x-webms::ui.panel>
    </div>

    <x-webms::ui.drawer icon="ph ph-funnel" :title="__('webms::labels.advanced_filter')">
        <div class="mb-6">
            <label class="mb-2 block text-sm font-medium">{{ __('webms::access.visibility') }}</label>
            <x-webms::ui.adv-select
                wire-model="filterVisibility"
                :live="true"
                :options="$this->visibilityOptions"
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
