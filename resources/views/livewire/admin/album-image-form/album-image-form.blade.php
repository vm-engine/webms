<div x-data="{ pageName: '{{ $this->title() }}' }">
    @include('webms::partials.breadcrumbs', ['breadcrumbs' => $this->breadcrumbs])

    <form x-data="cmsLocaleTabs('{{ \VmEngine\WebMS\Support\CmsLocale::primary() }}')" wire:submit="save">
        <div class="space-y-5 sm:space-y-6">

            {{-- File Preview --}}
            @if ($form->image && $form->image->file)
                <flux:card class="mb-5">
                    <div class="flex items-center gap-4">
                        <div class="flex size-12 flex-none items-center justify-center overflow-hidden rounded border border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800">
                            @if ($form->image->file->isImage())
                                <img class="size-full object-cover" src="{{ $form->image->file->getThumbnailUrl() }}" alt="" />
                            @else
                                <flux:icon.document class="size-6 text-zinc-400" />
                            @endif
                        </div>
                        <div class="space-y-0.5 text-sm text-zinc-500 dark:text-zinc-400">
                            <p class="font-medium text-zinc-700 dark:text-zinc-300">{{ $form->image->file->original_name ?? $form->image->file->filename }}</p>
                            <p>{{ strtoupper($form->image->file->extension) }} &bull; {{ $form->image->file->getHumanSize() }}</p>
                        </div>
                    </div>
                </flux:card>
            @endif

            {{-- Title & Caption --}}
            <x-webms::card :title="__('webms::labels.edit_image')"><div class="space-y-4">
                    <x-webms::locale-tabs :values="$form->translations" />
                    <flux:field x-show="isPrimary()">
<flux:label for="img_title">{{ __('webms::labels.image_title') }}</flux:label>
<flux:input id="img_title" type="text" wire:model="form.title" />
<flux:error name="form.title" />
</flux:field>
                    <x-webms::translation-input
                        field="title"
                        :label="__('webms::labels.image_title')"
                        :placeholder="$form->title"
                    />
                    <flux:field x-show="isPrimary()">
<flux:label for="img_caption">{{ __('webms::labels.caption') }}</flux:label>
<flux:textarea id="img_caption" rows="3" wire:model="form.caption" />
<flux:error name="form.caption" />
</flux:field>
                    <x-webms::translation-input
                        field="caption"
                        type="textarea"
                        :label="__('webms::labels.caption')"
                        :placeholder="Str::limit($form->caption, 120)"
                    />
                </div>
            </x-webms::card>

            <x-webms::custom-field-inputs :schema="$form->inputFieldSchema()" />

            {{-- Custom Variables --}}
            <livewire:webms::admin.custom-var-manager wire:model="form.customVars" :allow-add="$form->customVarAllowAdd" wire:key="cvm-image-{{ $imageId }}" />

        </div>
        <x-webms::save-bar
            :back="route('webms.admin.album.images', ['albumId' => $albumId])"
            can="webms.gallery.image.update"
        />
    </form>
</div>
