<div x-data="{ pageName: '{{ $this->title() }}' }">
    @include('webms::partials.breadcrumbs', ['breadcrumbs' => $this->breadcrumbs])

    <div class="space-y-5 sm:space-y-6">

        {{-- Add file --}}
        @if ($this->canManage($this->download, 'webms.download.file.create'))
            <x-webms::card :title="__('webms::labels.add_file')">
                <div class="grid gap-4 sm:grid-cols-2">
                    <flux:field class="sm:col-span-2">
                        <flux:label>{{ __('webms::labels.file') }} <span class="text-red-500">*</span></flux:label>
                        <livewire:webms::file-field
                            :record="true"
                            wire:model="newFileUrl"
                            picker-key="download-add"
                            wire:key="download-fm-add"
                        />
                        <flux:error name="newFileUrl" />
                    </flux:field>
                    <flux:field>
                        <flux:label for="newFileTitle">{{ __('webms::labels.title') }}</flux:label>
                        <flux:input
                            id="newFileTitle"
                            type="text"
                            wire:model="newFileTitle"
                        />
                    </flux:field>
                    <flux:field>
                        <flux:label for="newFileDescription">{{ __('webms::labels.description') }}</flux:label>
                        <flux:input
                            id="newFileDescription"
                            type="text"
                            wire:model="newFileDescription"
                        />
                    </flux:field>
                    <div class="flex justify-end sm:col-span-2">
                        <flux:button
                            variant="primary"
                            icon="plus"
                            wire:click="addFile"
                        >{{ __('webms::labels.add_file') }}</flux:button>
                    </div>
                </div>

                <x-webms::custom-field-inputs
                    :schema="$this->inputFieldSchema()"
                    model="customFieldValues"
                />

                <livewire:webms::admin.custom-var-manager
                    wire:model="newFileCustomVars"
                    :allow-add="$newFileCustomVarAllowAdd"
                    wire:key="cvm-new-file-{{ $downloadId }}"
                />
            </x-webms::card>
        @endif

        {{-- File list --}}
        <x-webms::card :title="__('webms::labels.files').' ('.$this->files->count().')'">
            <div
                class="divide-y divide-zinc-100 dark:divide-zinc-800"
                x-data="cmsSortableDownloadFiles()"
            >
                @forelse ($this->files as $file)
                    <div
                        class="flex items-center gap-4 py-3"
                        data-id="{{ $file->id }}"
                    >
                        <span class="drag-handle cursor-grab text-zinc-300 hover:text-zinc-500"><flux:icon.bars-3 class="size-5" /></span>
                        <div class="flex size-10 flex-none items-center justify-center overflow-hidden rounded border border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800">
                            @if ($file->file?->isImage())
                                <img
                                    class="size-full object-cover"
                                    src="{{ $file->file->getThumbnailUrl() }}"
                                    alt=""
                                >
                            @else
                                <flux:icon.document class="size-5 text-zinc-400" />
                            @endif
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-medium">
                                {{ $file->title ?: $file->file?->original_name ?? ($file->file?->filename ?? 'Untitled') }}
                            </p>
                            @if ($file->description)
                                <p class="truncate text-xs text-zinc-400">{{ $file->description }}</p>
                            @endif
                            @if ($file->file)
                                <p class="text-xs text-zinc-400">{{ $file->file->getHumanSize() }} &bull;
                                    {{ strtoupper($file->file->extension) }}</p>
                            @endif
                        </div>
                        <div class="flex flex-none items-center gap-1">
                            @if ($this->canManage($this->download, 'webms.download.file.update'))
                                <x-webms::row-link
                                    :label="__('webms::labels.edit')"
                                    :href="route('webms.admin.download.file.form', ['downloadId' => $downloadId, 'id' => $file->id])"
                                />
                            @endif
                            @if ($this->canManage($this->download, 'webms.download.file.delete'))
                                <x-ui::confirm-button
                                    method="deleteFile"
                                    :token="$file->delete_token"
                                    :label="__('webms::labels.delete')"
                                    :title="__('webms::labels.delete')"
                                    :message="__('webms::labels.delete_file_confirm')"
                                    :confirm-text="__('webms::labels.yes_delete')"
                                />
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="py-10 text-center text-zinc-400">
                        <flux:icon.folder-open class="mx-auto mb-2 size-8" />
                        {{ __('webms::labels.no_files') }}
                    </div>
                @endforelse
            </div>
        </x-webms::card>

        <div class="flex justify-start">
            <flux:button
                icon="arrow-left"
                :href="route('webms.admin.download.index')"
                wire:navigate
            >{{ __('webms::labels.back') }}</flux:button>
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
