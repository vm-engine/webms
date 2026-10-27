// <x-webms::ui.rte> — Jodit bound to a Livewire property.
//
// Ported from vm-engine/synapse's synapse-rte.js. Jodit is self-hosted: the
// component's @assets load jodit.min.js / jodit.min.css (the "fat" build with
// every plugin) before this file, so window.Jodit is available.
//
// Jodit owns its DOM (the Blade wrapper is wire:ignore'd). Changes are pushed
// with a deferred $wire.set (sent with the next request, like wire:model).

(() => {
    const extensions = {};

    // A module adds toolbar buttons (and Jodit options) by registering an
    // extension, then naming it on the tag:
    //   <x-webms::ui.rte extension="name" :extension-config="[...]">
    // setup(rte, config) runs before the editor is built (rte.editor is set
    // afterwards) and returns { buttons: [...], options: {...}, destroy() {} }.
    window.webmsRte = window.webmsRte || {
        extend(name, setup) {
            extensions[name] = setup;
        },
    };

    const DEFAULT_BUTTONS = [
        'undo', 'redo', '|',
        'paragraph', '|',
        'bold', 'italic', 'underline', 'strikethrough', '|',
        'left', 'center', 'right', '|',
        'ul', 'ol', '|',
        'link',
    ];

    const register = () => {
        Alpine.data('webmsRte', (config) => ({
            editor: null,
            extension: null,

            init() {
                if (!window.Jodit) {
                    // Assets missing: keep the plain textarea editable and bound.
                    console.error('[webms] Jodit is not loaded, using a plain textarea.');
                    this.$refs.textarea.addEventListener('input', (event) => {
                        this.$wire.set(config.field, event.target.value, false);
                    });
                    return;
                }

                const setup = config.extension ? extensions[config.extension] : null;
                this.extension = setup ? setup(this, config.extensionConfig || {}) : null;
                const extra = this.extension && this.extension.buttons ? this.extension.buttons : [];
                const options = this.extension && this.extension.options ? this.extension.options : {};

                this.editor = window.Jodit.make(this.$refs.textarea, Object.assign({
                    height: config.height,
                    toolbarAdaptive: false,
                    askBeforePasteHTML: false,
                    askBeforePasteFromWord: false,
                    defaultActionOnPaste: 'insert_clear_html',
                    buttons: [...(config.buttons || DEFAULT_BUTTONS), ...extra, '|', 'source'],
                }, options));

                this.editor.events.on('change', (value) => this.$wire.set(config.field, value, false));
            },

            destroy() {
                if (this.extension && this.extension.destroy) {
                    this.extension.destroy();
                }
                if (this.editor) {
                    this.editor.destruct();
                    this.editor = null;
                }
            },
        }));
    };

    if (window.Alpine) {
        register();
    } else {
        document.addEventListener('alpine:init', register);
    }
})();
