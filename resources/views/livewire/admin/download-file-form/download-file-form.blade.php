<div x-data="{ pageName: '{{ $this->title() }}' }">
    @include('webms::partials.breadcrumbs', ['breadcrumbs' => $this->breadcrumbs])

    <form x-data="cmsLocaleTabs('{{ \VmEngine\WebMS\Support\CmsLocale::primary() }}')" wire:submit="save">
        <div class="max-w-2xl space-y-5">

            {{-- File Preview --}}
            @if ($form->file && $form->file->file)
                <flux:card class="mb-5">
                    <div class="flex items-center gap-4">
                        <div class="flex size-12 flex-none items-center justify-center overflow-hidden rounded border border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800">
                            @if ($form->file->file->isImage())
                                <img class="size-full object-cover" src="{{ $form->file->file->getThumbnailUrl() }}" alt="" />
                            @else
                                <flux:icon.document class="size-6 text-zinc-400" />
                            @endif
                        </div>
                        <div class="space-y-0.5 text-sm text-zinc-500 dark:text-zinc-400">
                            <p class="font-medium text-zinc-700 dark:text-zinc-300">{{ $form->file->file->original_name ?? $form->file->file->filename }}</p>
                            <p>{{ strtoupper($form->file->file->extension) }} &bull; {{ $form->file->file->getHumanSize() }}</p>
                        </div>
                    </div>
                </flux:card>
            @endif

            {{-- Title & Description --}}
            <x-webms::card :title="__('webms::labels.edit_file')"><div class="space-y-4">
                    <x-webms::locale-tabs :values="$form->translations" />
                    <flux:field x-show="isPrimary()">
<flux:label for="file_title">{{ __('webms::labels.title') }}</flux:label>
<flux:input id="file_title" type="text" wire:model="form.title" />
<flux:error name="form.title" />
</flux:field>
                    <x-webms::translation-input
                        field="title"
                        :label="__('webms::labels.title')"
                        :placeholder="$form->title"
                    />
                    <flux:field x-show="isPrimary()">
<flux:label>{{ __('webms::labels.description') }}</flux:label>
<x-webms::rte
                            name="form.description"
                            :value="$form->description"
                            height="250"
                        />
<flux:error name="form.description" />
</flux:field>
                    <x-webms::translation-input
                        field="description"
                        type="rte"
                        :label="__('webms::labels.description')"
                        :height="250"
                        :values="$form->translations"
                    />
                </div>
            </x-webms::card>

            <x-webms::custom-field-inputs :schema="$form->inputFieldSchema()" />

            {{-- Custom Variables --}}
            <livewire:webms::admin.custom-var-manager wire:model="form.customVars" :allow-add="$form->customVarAllowAdd" wire:key="cvm-dlfile-{{ $fileId }}" />

        </div>
        <x-webms::save-bar
            :back="route('webms.admin.download.files', ['downloadId' => $downloadId])"
            can="webms.download.file.update"
        />
    </form>

    @if ($form->file->mediaGalleriesEnabled())
        <div class="mb-20 max-w-2xl">
            <livewire:webms::admin.media-gallery-manager
                :owner="$form->file"
                wire:key="mgm-dlfile-{{ $fileId }}"
            />
        </div>
    @endif
</div>
