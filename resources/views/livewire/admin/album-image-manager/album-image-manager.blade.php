<div x-data="cmsAlbumImagePreview('{{ $this->title() }}')">
    @include('webms::partials.breadcrumbs', ['breadcrumbs' => $this->breadcrumbs])

    <div class="space-y-5 sm:space-y-6">

        {{-- Add image --}}
        @if ($this->canManage($this->album, 'webms.gallery.image.create'))
            <x-webms::card :title="__('webms::labels.add_image')">
                <div class="grid gap-4 sm:grid-cols-3">
                    <flux:field class="sm:col-span-3">
                        <flux:label>{{ __('webms::labels.image') }} <span class="text-red-500">*</span></flux:label>
                        <livewire:webms::file-field
                            :record="true"
                            wire:model="newImageUrl"
                            accept="image/*"
                            picker-key="album-add"
                            wire:key="album-fm-add"
                        />
                        <flux:error name="newImageUrl" />
                    </flux:field>
                    <flux:field>
                        <flux:label for="newImageTitle">{{ __('webms::labels.image_title') }}</flux:label>
                        <flux:input
                            id="newImageTitle"
                            type="text"
                            wire:model="newImageTitle"
                        />
<flux:description>{{ __('webms::labels.image_title_help') }}</flux:description>
                    </flux:field>
                    <flux:field>
                        <flux:label for="newImageCaption">{{ __('webms::labels.caption') }}</flux:label>
                        <flux:input
                            id="newImageCaption"
                            type="text"
                            wire:model="newImageCaption"
                        />
                    </flux:field>
                    <div class="flex items-end">
                        <flux:button
                            class="w-full"
                            variant="primary"
                            icon="plus"
                            wire:click="addImage"
                        >{{ __('webms::labels.add_image') }}</flux:button>
                    </div>
                </div>

                <x-webms::custom-field-inputs
                    :schema="$this->inputFieldSchema()"
                    model="customFieldValues"
                />

                <livewire:webms::admin.custom-var-manager
                    wire:model="newImageCustomVars"
                    :allow-add="$newImageCustomVarAllowAdd"
                    wire:key="cvm-new-image-{{ $albumId }}"
                />
            </x-webms::card>
        @endif

        {{-- Image grid --}}
        <x-webms::card :title="__('webms::labels.images').' ('.$this->images->count().')'">
            <div
                class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4"
                x-data="cmsSortableAlbumImages()"
            >
                @forelse ($this->images as $image)
                    <div
                        class="group relative overflow-hidden rounded-lg border border-zinc-200 dark:border-zinc-700"
                        data-id="{{ $image->id }}"
                    >
                        <div class="aspect-square bg-zinc-100 dark:bg-zinc-800">
                            @if ($image->file)
                                <img
                                    class="size-full cursor-zoom-in object-cover"
                                    src="{{ $image->file->getUrl() }}"
                                    alt="{{ $image->title }}"
                                    loading="lazy"
                                    @click.stop="showPreview('{{ $image->file->getUrl() }}', '{{ addslashes((string) $image->title) }}')"
                                />
                            @else
                                <div class="flex h-full items-center justify-center text-zinc-400">
                                    <flux:icon.photo class="size-8" />
                                </div>
                            @endif
                        </div>
                        @if ($image->title)
                            <div class="truncate px-2 py-1 text-xs">{{ $image->title }}</div>
                        @endif
                        <div class="absolute end-1 top-1 flex items-center gap-1 rounded-md bg-white/90 p-0.5 dark:bg-zinc-900/90">
                            @if ($this->canManage($this->album, 'webms.gallery.image.delete'))
                                <x-ui::confirm-button
                                    method="deleteImage"
                                    :token="$image->delete_token"
                                    :label="__('webms::labels.delete')"
                                    :title="__('webms::labels.delete')"
                                    :message="__('webms::labels.delete_image_confirm')"
                                    :confirm-text="__('webms::labels.yes_delete')"
                                />
                            @endif
                            @if ($this->canManage($this->album, 'webms.gallery.image.update'))
                                <x-webms::row-link
                                    icon="pencil"
                                    :label="__('webms::labels.edit')"
                                    :href="route('webms.admin.album.image.form', ['albumId' => $albumId, 'id' => $image->id])"
                                />
                            @endif
                            <span
                                class="drag-handle flex size-8 cursor-grab items-center justify-center text-zinc-400"
                                title="Drag to reorder"
                            ><flux:icon.bars-3 class="size-4" /></span>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-8 text-center text-zinc-400">
                        {{ __('webms::labels.no_images') }}
                    </div>
                @endforelse
            </div>
        </x-webms::card>

        <div class="flex justify-start">
            <flux:button
                icon="arrow-left"
                :href="route('webms.admin.album.index')"
                wire:navigate
            >{{ __('webms::labels.back') }}</flux:button>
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
            <flux:button
                class="absolute -end-3 -top-3 rounded-full"
                size="sm"
                square
                icon="x-mark"
                aria-label="{{ __('webms::labels.close') }}"
                @click="closePreview()"
                tooltip="{{ __('webms::labels.close') }}" />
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
