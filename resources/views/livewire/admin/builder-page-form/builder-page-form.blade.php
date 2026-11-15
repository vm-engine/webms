{{-- pageName (read by the breadcrumbs partial) is cmsBuilderSlugForm's first argument. --}}
<div x-data="cmsBuilderSlugForm('{{ $this->title() }}', {{ $builderPageId ? 'false' : 'true' }})">
    @include('webms::partials.breadcrumbs', ['breadcrumbs' => $this->breadcrumbs])

    <x-webms::ui.panel :title="__('webms::builder.settings_title')">
        <form
            class="webms-panel-body space-y-4 px-5 py-4 sm:px-6"
            x-data="cmsLocaleTabs('{{ $this->primaryLocale() }}')"
            wire:submit="save"
        >
            <x-webms::locale-tabs :values="$form->translations" />

            <div x-show="isPrimary()">
                <label
                    class="form-label required"
                    for="title"
                >{{ __('webms::labels.title') }}</label>
                <input
                    class="form-input @error('form.title') has-error @enderror"
                    id="title"
                    type="text"
                    wire:model.blur="form.title"
                    @blur="handleTitleBlur($event.target.value)"
                />
                @error('form.title')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>
            <x-webms::translation-input
                field="title"
                :label="__('webms::labels.title')"
                :placeholder="$form->title"
                :values="$form->translations"
            />

            <div>
                <label
                    class="form-label required"
                    for="slug"
                >{{ __('webms::labels.slug') }}</label>
                <input
                    class="form-input @error('form.slug') has-error @enderror"
                    id="slug"
                    type="text"
                    wire:model.live.blur="form.slug"
                    @input="stopAutoSlug"
                />
                @error('form.slug')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label
                    class="form-label required"
                    for="template"
                >{{ __('webms::builder.template') }}</label>
                <select
                    class="form-select @error('form.template') has-error @enderror"
                    id="template"
                    wire:model="form.template"
                >
                    @foreach ($this->templateOptions as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                    @endforeach
                </select>
                @error('form.template')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div x-show="isPrimary()">
                <label
                    class="form-label"
                    for="meta_title"
                >{{ __('webms::labels.meta_title') }}</label>
                <input
                    class="form-input @error('form.meta_title') has-error @enderror"
                    id="meta_title"
                    type="text"
                    wire:model="form.meta_title"
                />
                @error('form.meta_title')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>
            <x-webms::translation-input
                field="meta_title"
                :label="__('webms::labels.meta_title')"
                :placeholder="$form->meta_title"
                :values="$form->translations"
            />

            <div x-show="isPrimary()">
                <label
                    class="form-label"
                    for="meta_description"
                >{{ __('webms::labels.meta_description') }}</label>
                <textarea
                    class="form-input @error('form.meta_description') has-error @enderror"
                    id="meta_description"
                    rows="3"
                    wire:model="form.meta_description"
                ></textarea>
                @error('form.meta_description')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>
            <x-webms::translation-input
                field="meta_description"
                type="textarea"
                :label="__('webms::labels.meta_description')"
                :placeholder="$form->meta_description"
                :values="$form->translations"
            />

            <div class="flex flex-wrap justify-end gap-3 pt-2">
                <a
                    class="btn secondary"
                    href="{{ route('webms.admin.builder.index') }}"
                    wire:navigate
                >{{ __('webms::labels.cancel') }}</a>
                @if ($builderPageId)
                    <a
                        class="btn secondary"
                        href="{{ route('webms.admin.builder.editor', ['id' => $builderPageId]) }}"
                    ><span class="ph ph-layout"></span> {{ __('webms::builder.open_builder') }}</a>
                @endif
                <button
                    class="btn primary"
                    type="submit"
                ><span class="ph ph-floppy-disk"></span> {{ __('webms::labels.save') }}</button>
            </div>
        </form>
    </x-webms::ui.panel>
</div>
