{{-- pageName (read by the breadcrumbs partial) is cmsBuilderSlugForm's first argument. --}}
<div x-data="cmsBuilderSlugForm('{{ $this->title() }}', {{ $builderPageId ? 'false' : 'true' }})">
    @include('webms::partials.breadcrumbs', ['breadcrumbs' => $this->breadcrumbs])

    <x-webms::card :title="__('webms::builder.settings_title')">
        <form
            class="space-y-4"
            x-data="cmsLocaleTabs('{{ $this->primaryLocale() }}')"
            wire:submit="save"
        >
            <x-webms::locale-tabs :values="$form->translations" />

            <flux:field x-show="isPrimary()">
<flux:label for="title">{{ __('webms::labels.title') }} <span class="text-red-500">*</span></flux:label>
<flux:input id="title" type="text" wire:model.blur="form.title" @blur="handleTitleBlur($event.target.value)" />
<flux:error name="form.title" />
</flux:field>
            <x-webms::translation-input
                field="title"
                :label="__('webms::labels.title')"
                :placeholder="$form->title"
                :values="$form->translations"
            />

            <flux:field>
<flux:label for="slug">{{ __('webms::labels.slug') }} <span class="text-red-500">*</span></flux:label>
<flux:input id="slug" type="text" wire:model.live.blur="form.slug" @input="stopAutoSlug" />
<flux:description>{{ __('webms::labels.slug_hint') }}</flux:description>
<flux:error name="form.slug" />
</flux:field>

            <flux:field>
                <flux:label for="template">{{ __('webms::builder.template') }} <span class="text-red-500">*</span></flux:label>
                <flux:select id="template" wire:model="form.template">
                    @foreach ($this->templateOptions as $key => $label)
                        <flux:select.option value="{{ $key }}">{{ $label }}</flux:select.option>
                    @endforeach
                </flux:select>
                <flux:error name="form.template" />
            </flux:field>

            <flux:field x-show="isPrimary()">
<flux:label for="meta_title">{{ __('webms::labels.meta_title') }}</flux:label>
<flux:input id="meta_title" type="text" wire:model="form.meta_title" />
<flux:error name="form.meta_title" />
</flux:field>
            <x-webms::translation-input
                field="meta_title"
                :label="__('webms::labels.meta_title')"
                :placeholder="$form->meta_title"
                :values="$form->translations"
            />

            <flux:field x-show="isPrimary()">
<flux:label for="meta_description">{{ __('webms::labels.meta_description') }}</flux:label>
<flux:textarea id="meta_description" rows="3" wire:model="form.meta_description" />
<flux:error name="form.meta_description" />
</flux:field>
            <x-webms::translation-input
                field="meta_description"
                type="textarea"
                :label="__('webms::labels.meta_description')"
                :placeholder="$form->meta_description"
                :values="$form->translations"
            />

            <div class="flex flex-wrap justify-end gap-2 pt-2">
                <flux:button
                    :href="route('webms.admin.builder.index')"
                    wire:navigate
                >{{ __('webms::labels.cancel') }}</flux:button>
                @if ($builderPageId)
                    <flux:button
                        icon="squares-2x2"
                        :href="route('webms.admin.builder.editor', ['id' => $builderPageId])"
                    >{{ __('webms::builder.open_builder') }}</flux:button>
                @endif
                <flux:button
                    type="submit"
                    variant="primary"
                    icon="check"
                >{{ __('webms::labels.save') }}</flux:button>
            </div>
        </form>
    </x-webms::card>
</div>
