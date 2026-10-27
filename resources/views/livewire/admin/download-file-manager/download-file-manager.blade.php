<div x-data="{ pageName: '{{ $this->title() }}' }">
    <x-webms::ui.confirm-dialog />
    @include('webms::partials.breadcrumbs', ['breadcrumbs' => $this->breadcrumbs])

    <div class="space-y-5 sm:space-y-6">

        {{-- Add file --}}
        @if ($this->canManage($this->download, 'webms.download.file.create'))
        <x-webms::ui.panel :title="__('webms::labels.add_file')">
            <div class="webms-panel-body p-5 sm:p-6">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label class="form-label required">{{ __('webms::labels.file') }}</label>
                        <livewire:webms::file-field
                            :record="true"
                            wire:model="newFileUrl"
                            picker-key="download-add"
                            wire:key="download-fm-add"
                        />
                        @error('newFileUrl')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label
                            class="form-label"
                            for="newFileTitle"
                        >{{ __('webms::labels.title') }}</label>
                        <input
                            class="form-input"
                            id="newFileTitle"
                            type="text"
                            wire:model="newFileTitle"
                        />
                    </div>
                    <div>
                        <label
                            class="form-label"
                            for="newFileDescription"
                        >{{ __('webms::labels.description') }}</label>
                        <input
                            class="form-input"
                            id="newFileDescription"
                            type="text"
                            wire:model="newFileDescription"
                        />
                    </div>
                    <div class="sm:col-span-2 flex justify-end">
                        <button
                            class="btn primary"
                            type="button"
                            wire:click="addFile"
                        >
                            <span class="ph ph-plus"></span> {{ __('webms::labels.add_file') }}
                        </button>
                    </div>
                </div>

                <x-webms::custom-field-inputs :schema="$this->inputFieldSchema()" model="customFieldValues" />

                <livewire:webms::admin.custom-var-manager
                    wire:model="newFileCustomVars"
                    :allow-add="$newFileCustomVarAllowAdd"
                    wire:key="cvm-new-file-{{ $downloadId }}"
                />
            </div>
        </x-webms::ui.panel>
        @endif

        {{-- File list --}}
        <x-webms::ui.panel :title="__('webms::labels.files') . ' (' . $this->files->count() . ')'">
            <div
                class="webms-panel-body divide-y divide-gray-100 dark:divide-gray-800"
                x-data="cmsSortableDownloadFiles()"
            >
                @forelse($this->files as $file)
                    <div
                        class="flex items-center gap-4 px-5 py-3"
                        data-id="{{ $file->id }}"
                    >
                        <span
                            class="drag-handle ph ph-dots-six-vertical cursor-grab text-gray-300 hover:text-gray-500"
                        ></span>
                        <div
                            class="flex-none w-10 h-10 rounded border border-gray-200 dark:border-gray-700 flex items-center justify-center bg-gray-50 dark:bg-gray-800">
                            @if ($file->file?->isImage())
                                <img
                                    class="w-full h-full object-cover rounded"
                                    src="{{ $file->file->getThumbnailUrl() }}"
                                    alt=""
                                >
                            @else
                                <span class="ph ph-file text-gray-400 text-lg"></span>
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-medium text-sm truncate">
                                {{ $file->title ?: $file->file?->original_name ?? ($file->file?->filename ?? 'Untitled') }}
                            </p>
                            @if ($file->description)
                                <p class="text-xs text-gray-400 truncate">{{ $file->description }}</p>
                            @endif
                            @if ($file->file)
                                <p class="text-xs text-gray-400">{{ $file->file->getHumanSize() }} &bull;
                                    {{ strtoupper($file->file->extension) }}</p>
                            @endif
                        </div>
                        <div class="flex items-center gap-1 flex-none">
                            @if ($this->canManage($this->download, 'webms.download.file.update'))
                            <a
                                class="btn-icon warning has-tooltip group"
                                href="{{ route('webms.admin.download.file.form', ['downloadId' => $downloadId, 'id' => $file->id]) }}"
                                wire:navigate
                            >
                                <span class="ph ph-pencil-simple"></span>
                                <span class="tooltip">{{ __('webms::labels.edit') }}</span>
                            </a>
                            @endif
                            @if ($this->canManage($this->download, 'webms.download.file.delete'))
                            <button
                                class="btn-icon danger has-tooltip group"
                                data-id="{{ $file->id }}"
                                data-component="{{ $this->getId() }}"
                                type="button"
                                @click="$dispatch('webms-confirm', {
                                    title: '{{ __('webms::labels.delete') }}',
                                    message: '{{ __('webms::labels.delete_file_confirm') }}',
                                    confirmText: '{{ __('webms::labels.yes_delete') }}',
                                    confirmColor: 'danger',
                                    icon: 'ph ph-trash',
                                    wireMethod: 'deleteFile',
                                    wireParams: ['{{ $file->delete_token }}'],
                                    wireComponent: $el.dataset.component
                                })"
                            >
                                <span class="ph ph-trash"></span>
                                <span class="tooltip">{{ __('webms::labels.delete') }}</span>
                            </button>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="py-10 text-center text-gray-400">
                        <span class="ph ph-folder-open text-3xl mb-2 block"></span>
                        {{ __('webms::labels.no_files') }}
                    </div>
                @endforelse
            </div>
        </x-webms::ui.panel>

        <div class="flex justify-start">
            <a
                class="btn secondary"
                href="{{ route('webms.admin.download.index') }}"
                wire:navigate
            >
                <span class="ph ph-arrow-left"></span> {{ __('webms::labels.back') }}
            </a>
        </div>
    </div>
</div>

<script nonce="{{ csp_nonce() }}">
    (() => {
        const register = () => {
            Alpine.data('cmsSortableDownloadFiles', () => ({
                init() {
                    new Sortable(this.$el, {
                        animation: 150,
                        handle: '.drag-handle',
                        onEnd: () => {
                            const ids = Array.from(this.$el.querySelectorAll(
                                '[data-id]')).map(el =>
                                parseInt(el.dataset.id));
                            this.$wire.updateOrder(ids);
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
