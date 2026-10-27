<div x-data="cmsAlbumImagePreview('{{ $this->title() }}')">
    <x-webms::ui.confirm-dialog />
    @include('webms::partials.breadcrumbs', ['breadcrumbs' => $this->breadcrumbs])

    <div class="space-y-5 sm:space-y-6">

        {{-- Add image --}}
        @if ($this->canManage($this->album, 'webms.gallery.image.create'))
        <x-webms::ui.panel :title="__('webms::labels.add_image')">
            <div class="webms-panel-body p-5 sm:p-6">
                <div class="grid gap-4 sm:grid-cols-3">
                    <div class="sm:col-span-3">
                        <label class="form-label required">{{ __('webms::labels.image_url') }}</label>
                        <livewire:webms::file-field
                            :record="true"
                            wire:model="newImageUrl"
                            accept="image/*"
                            picker-key="album-add"
                            wire:key="album-fm-add"
                        />
                        @error('newImageUrl')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label
                            class="form-label"
                            for="newImageTitle"
                        >{{ __('webms::labels.image_title') }}</label>
                        <input
                            class="form-input"
                            id="newImageTitle"
                            type="text"
                            wire:model="newImageTitle"
                        />
                    </div>
                    <div>
                        <label
                            class="form-label"
                            for="newImageCaption"
                        >{{ __('webms::labels.caption') }}</label>
                        <input
                            class="form-input"
                            id="newImageCaption"
                            type="text"
                            wire:model="newImageCaption"
                        />
                    </div>
                    <div class="flex items-end">
                        <button
                            class="btn primary w-full"
                            type="button"
                            wire:click="addImage"
                        >
                            <span class="ph ph-plus"></span> {{ __('webms::labels.add_image') }}
                        </button>
                    </div>
                </div>

                <x-webms::custom-field-inputs :schema="$this->inputFieldSchema()" model="customFieldValues" />

                <livewire:webms::admin.custom-var-manager
                    wire:model="newImageCustomVars"
                    :allow-add="$newImageCustomVarAllowAdd"
                    wire:key="cvm-new-image-{{ $albumId }}"
                />
            </div>
        </x-webms::ui.panel>
        @endif

        {{-- Image grid --}}
        <x-webms::ui.panel :title="__('webms::labels.images') . ' (' . $this->images->count() . ')'">
            <div
                class="webms-panel-body grid grid-cols-2 gap-4 p-5 sm:grid-cols-3 sm:p-6 lg:grid-cols-4"
                x-data="cmsSortableAlbumImages()"
            >
                @forelse($this->images as $image)
                    <div
                        class="group relative overflow-hidden rounded-lg border border-gray-200 dark:border-gray-700"
                        data-id="{{ $image->id }}"
                    >
                        <div class="aspect-square bg-gray-100 dark:bg-gray-800">
                            @if ($image->file)
                                <img
                                    class="h-full w-full cursor-zoom-in object-cover"
                                    src="{{ $image->file->getUrl() }}"
                                    alt="{{ $image->title }}"
                                    loading="lazy"
                                    @click.stop="showPreview('{{ $image->file->getUrl() }}', '{{ addslashes((string) $image->title) }}')"
                                />
                            @else
                                <div class="flex h-full items-center justify-center text-gray-400">
                                    <span class="ph ph-image text-3xl"></span>
                                </div>
                            @endif
                        </div>
                        @if ($image->title)
                            <div class="truncate px-2 py-1 text-xs">{{ $image->title }}</div>
                        @endif
                        <div class="absolute right-1 top-1 hidden gap-1 group-hover:flex">
                            @if ($this->canManage($this->album, 'webms.gallery.image.delete'))
                            <button
                                class="btn xs danger"
                                type="button"
                                data-title="{{ __('webms::labels.delete') }}"
                                data-message="{{ __('webms::labels.delete_image_confirm') }}"
                                data-confirm="{{ __('webms::labels.yes_delete') }}"
                                data-id="{{ $image->id }}"
                                data-component="{{ $this->getId() }}"
                                @click.stop="$dispatch('webms-confirm', {
                                    title: $el.dataset.title,
                                    message: $el.dataset.message,
                                    confirmText: $el.dataset.confirm,
                                    confirmColor: 'danger',
                                    icon: 'ph ph-trash',
                                    wireMethod: 'deleteImage',
                                    wireParams: ['{{ $image->delete_token }}'],
                                    wireComponent: $el.dataset.component
                                })"
                            >
                                <span class="ph ph-trash"></span>
                            </button>
                            @endif
                            @if ($this->canManage($this->album, 'webms.gallery.image.update'))
                            <a
                                class="btn xs secondary"
                                href="{{ route('webms.admin.album.image.form', ['albumId' => $albumId, 'id' => $image->id]) }}"
                                title="{{ __('webms::labels.edit') }}"
                                wire:navigate
                            >
                                <span class="ph ph-pen"></span>
                            </a>
                            @endif
                            <span
                                class="btn xs secondary cursor-grab"
                                title="Drag to reorder"
                            >
                                <span class="ph ph-dots-six-vertical"></span>
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="col-span-4 py-8 text-center text-gray-400">
                        {{ __('webms::labels.no_images') }}
                    </div>
                @endforelse
            </div>
        </x-webms::ui.panel>

        <div class="flex justify-start">
            <a
                class="btn secondary"
                href="{{ route('webms.admin.album.index') }}"
                wire:navigate
            >
                <span class="ph ph-arrow-left"></span> {{ __('webms::labels.back') }}
            </a>
        </div>
    </div>

    {{-- Image preview lightbox --}}
    <div
        class="fixed inset-0 z-[9999] flex items-center justify-center bg-black/80"
        x-show="previewUrl !== null"
        x-cloak
        x-transition
        @click="closePreview()"
        @keydown.escape.window="closePreview()"
    >
        <div
            class="relative max-h-[90vh] max-w-[90vw]"
            @click.stop
        >
            <img
                class="max-h-[85vh] max-w-[85vw] rounded-lg object-contain shadow-2xl"
                :src="previewUrl"
                :alt="previewTitle"
            />
            <div
                class="mt-2 text-center text-sm text-white/80"
                x-show="previewTitle"
                x-text="previewTitle"
            ></div>
            <button
                class="absolute -right-3 -top-3 flex h-8 w-8 items-center justify-center rounded-full bg-white text-gray-800 shadow-lg hover:bg-gray-100"
                type="button"
                @click="closePreview()"
            >
                <span class="ph ph-x text-sm"></span>
            </button>
        </div>
    </div>

</div>

<script nonce="{{ csp_nonce() }}">
    (() => {
        const register = () => {
            Alpine.data('cmsAlbumImagePreview', (pageName) => ({
                pageName,
                previewUrl: null,
                previewTitle: null,
                showPreview(url, title) {
                    this.previewUrl = url;
                    this.previewTitle = title;
                },
                closePreview() {
                    this.previewUrl = null;
                    this.previewTitle = null;
                },
            }));

            Alpine.data('cmsSortableAlbumImages', () => ({
                init() {
                    new Sortable(this.$el, {
                        animation: 150,
                        onEnd: () => {
                            const ids = Array.from(this.$el.querySelectorAll(
                                    '[data-id]'))
                                .map(el =>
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
