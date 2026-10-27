<div class="webms-file-field">
    @if ($this->usesFileManager)
        <livewire:filemanager::file-picker
            wire:model="value"
            :label="$label"
            :accept="$accept"
            :folder="$folder"
            :picker-key="$pickerKey"
            wire:key="webms-file-picker-{{ $pickerKey ?: $this->getId() }}"
        />
    @else
        @if ($label !== '')
            <label
                class="form-label"
                for="{{ $this->inputId }}"
            >{{ $label }}</label>
        @endif

        @if ($value !== '')
            <div class="webms-file-field__current">
                @if ($this->isImage)
                    <img
                        class="webms-file-field__preview"
                        src="{{ $value }}"
                        alt=""
                    >
                @endif
                <a
                    class="webms-file-field__link"
                    href="{{ $value }}"
                    target="_blank"
                    rel="noopener"
                >{{ basename(parse_url($value, PHP_URL_PATH) ?: $value) }}</a>
                <button
                    class="btn btn-icon secondary xs"
                    type="button"
                    wire:click="clear"
                    aria-label="{{ __('webms::labels.remove') }}"
                    title="{{ __('webms::labels.remove') }}"
                >
                    <i
                        class="ph ph-x"
                        aria-hidden="true"
                    ></i>
                </button>
            </div>
        @endif

        <input
            class="form-input @error('upload') has-error @enderror"
            id="{{ $this->inputId }}"
            type="file"
            wire:model="upload"
            @if ($accept !== '*') accept="{{ $accept }}" @endif
        >
        <p
            class="form-help"
            wire:loading
            wire:target="upload"
        >{{ __('webms::labels.uploading') }}</p>
        @error('upload')
            <p class="form-error-message">{{ $message }}</p>
        @enderror
    @endif
</div>
