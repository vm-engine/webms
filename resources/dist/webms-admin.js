/**
 * vm-engine/webms admin bootstrap: the Livewire $wire proxy fix and query-string
 * restore. The UI kit comes from vm-engine/ui-kit; CMS helpers live in webms-admin-cms.js.
 * Values from Blade reach Alpine.data() as json_encode()d literals: the CSP-safe
 * Alpine build has no JSON global, so never @js() there.
 */
document.addEventListener('livewire:init', () => {
    Livewire.hook("component.init", ({ component }) => {
        const wire = component.$wire;

        component.$wire = component.el.$wire = new Proxy(wire, {
            get(target, property) {
                if (typeof property === "string" && property in Object.prototype) {
                    return Object.prototype[property];
                }

                return wire[property];
            },
            set(target, property, value) {
                wire[property] = value;

                return true;
            },
        });
    });
});

// RemembersQueryParams: when a list component restores filters from the session,
// Livewire's #[Url] tracking never writes them to the address bar. Merge them in so
// the URL matches what's on screen (and can be shared/bookmarked).
window.addEventListener("webms-restored-query", (event) => {
    const detail = Array.isArray(event.detail) ? event.detail[0] : event.detail;
    const query = detail && detail.query;
    if (!query) return;

    const url = new URL(window.location.href);
    Object.entries(query).forEach(([key, value]) => url.searchParams.set(key, value));
    window.history.replaceState(window.history.state, "", url);
});

// CMS admin helpers. SortableJS (drag-and-drop reordering) is vendored and loaded by the
// admin layout as window.Sortable.

// alpine:init fires once per full page load. After a wire:navigate from another layout this entry
// loads with Alpine already running, so register right away when it is.
const onAlpine = (register) => (window.Alpine ? register() : document.addEventListener('alpine:init', register));

// File-manager buttons for <x-ui::rte extension="webms-fm"> (see <x-webms::jodit>).
// The image/file/video buttons open the vm-engine/file-manager picker instead of Jodit's own
// uploader, so uploads stay under FM's permissions and storage.
// ui-kit's rte.js reuses an existing window.uiRte, so the registry is created here when this
// bundle runs first (a page without an editor loads rte.js only after wire:navigate).
onAlpine(() => {
    window.uiRte = window.uiRte || {
        extensions: {},
        extend(name, setup) {
            this.extensions[name] = setup;
        },
    };

    window.uiRte.extend('webms-fm', (rte, config) => {
        let pending = null;

        const insertFile = (mode, file) => {
            const editor = rte.editor;
            if (mode === 'image') {
                editor.s.insertImage(file.url);
                return;
            }
            if (mode === 'video') {
                const video = editor.createInside.element('video');
                video.setAttribute('src', file.url);
                video.setAttribute('controls', 'controls');
                editor.s.insertNode(video);
                return;
            }
            const link = editor.createInside.element('a');
            link.setAttribute('href', file.url);
            link.textContent = (editor.s.sel && editor.s.sel.toString()) || file.path.split('/').pop();
            editor.s.insertNode(link);
        };

        // One persistent listener filtered by pickerKey: a cancelled picker
        // leaves nothing behind, and other editors on the page are ignored.
        const onFileSelected = (event) => {
            if (event.detail.key !== config.pickerKey || pending === null || !rte.editor) return;
            insertFile(pending, event.detail);
            pending = null;
        };
        window.addEventListener('fm:file-selected', onFileSelected);

        const openPicker = (mode) => {
            pending = mode;
            const accept = { image: 'image/*', video: 'video/*' }[mode] || '*';
            Livewire.dispatch('fm:open-picker', { accept, key: config.pickerKey });
        };

        return {
            buttons: [
                { name: 'fmFile', icon: 'file', tooltip: config.labels.file, exec: () => openPicker('file') },
                { name: 'fmImage', icon: 'image', tooltip: config.labels.image, exec: () => openPicker('image') },
                { name: 'fmVideo', icon: 'video', tooltip: config.labels.video, exec: () => openPicker('video') },
            ],
            destroy() {
                window.removeEventListener('fm:file-selected', onFileSelected);
            },
        };
    });
});

// Admin layout shell: the sidebar is a drawer below the lg breakpoint.
onAlpine(() => {
    Alpine.data('webmsAdminShell', () => ({
        sidebarOpen: false,
        get sidebarClass() {
            return this.sidebarOpen ? 'translate-x-0' : '';
        },
        toggleSidebar() {
            this.sidebarOpen = !this.sidebarOpen;
        },
        closeSidebar() {
            this.sidebarOpen = false;
        },
    }));
});

// Upload buttons for <x-ui::rte extension="webms-upload"> (used when
// vm-engine/file-manager is not enabled). Jodit's own uploader posts to WebMS's
// editor upload endpoint, which answers in Jodit's native format.
onAlpine(() => {
    window.uiRte = window.uiRte || {
        extensions: {},
        extend(name, setup) {
            this.extensions[name] = setup;
        },
    };

    window.uiRte.extend('webms-upload', (rte, config) => ({
        buttons: ['image', 'file'],
        options: {
            uploader: {
                url: config.uploadUrl,
                headers: { 'X-CSRF-TOKEN': config.csrf, Accept: 'application/json' },
                format: 'json',
            },
        },
    }));
});

// <x-webms::locale-tabs> / <x-webms::translation-input> — which language a
// translatable form is showing. Set on the <form> as
// x-data="cmsLocaleTabs('<primary>')"; views only call these methods (CSP build).
onAlpine(() => {
    Alpine.data('cmsLocaleTabs', (primary) => ({
        locale: primary,
        primary,
        select(locale) {
            this.locale = locale;
        },
        is(locale) {
            return this.locale === locale;
        },
        isPrimary() {
            return this.locale === this.primary;
        },
    }));
});

// <x-webms::form-layout> — long CMS editors. Submits via $wire.save(); on a
// validation failure, opens the collapsed panel holding the first error and
// focuses it. While $wire.form differs from its load-time snapshot, warns
// before a reload/close or a wire:navigate away. Comparing the whole form
// state (not DOM input events) also catches Jodit, file-picker, adv-select
// and custom-var changes, which never fire `input` on the form.
onAlpine(() => {
    Alpine.data('cmsForm', (confirmMessage) => ({
        snapshot: null,
        saving: false,

        init() {
            this.$nextTick(() => {
                this.snapshot = this.serialize();
            });
            this.onBeforeUnload = (event) => {
                if (this.isDirty) {
                    event.preventDefault();
                    event.returnValue = '';
                }
            };
            this.onNavigate = (event) => {
                if (this.isDirty && !window.confirm(confirmMessage)) {
                    event.preventDefault();
                }
            };
            window.addEventListener('beforeunload', this.onBeforeUnload);
            document.addEventListener('livewire:navigate', this.onNavigate);
        },

        destroy() {
            window.removeEventListener('beforeunload', this.onBeforeUnload);
            document.removeEventListener('livewire:navigate', this.onNavigate);
        },

        serialize() {
            return JSON.stringify(this.$wire.form);
        },

        get isDirty() {
            return !this.saving && this.snapshot !== null && this.serialize() !== this.snapshot;
        },

        async submit() {
            this.saving = true;
            try {
                await this.$wire.save();
            } catch (error) {
                // Request failed (network/500): re-arm the guard, edits are still unsaved.
                this.saving = false;
                throw error;
            }
            await this.$nextTick();
            // No error rendered → the save succeeded and a redirect is under way;
            // keep `saving` so the guard doesn't block it.
            if (this.revealFirstError()) {
                this.saving = false;
            }
        },

        // Focus the first inline error (opening its collapsed panel), or the
        // summary when the failing field has no inline @error. False = no errors.
        revealFirstError() {
            const error = this.$root.querySelector('[data-flux-error]:not(.hidden)');
            const summary = this.$root.querySelector('[data-webms-error-summary]');
            if (!error) {
                if (!summary) {
                    return false;
                }
                summary.scrollIntoView({ block: 'start', behavior: 'smooth' });
                summary.focus({ preventScroll: true });
                return true;
            }
            const collapsible = error.closest('[data-webms-collapsible]');
            if (collapsible) {
                Alpine.$data(collapsible).open = true;
            }
            this.$nextTick(() => {
                const field = error.parentElement.querySelector('input:not([type=hidden]), textarea, select, [tabindex]');
                error.scrollIntoView({ block: 'center', behavior: 'smooth' });
                if (field) {
                    field.focus({ preventScroll: true });
                }
            });
            return true;
        },
    }));
});

// Page builder: the editor shell (device widths, canvas messages, remove confirmation)
// and the builder page settings form's auto-slug.
onAlpine(() => {
    Alpine.data('cmsBuilderEditor', (pageName) => ({
        pageName,
        device: 'desktop',
        get frameClass() {
            return {
                desktop: 'w-full',
                tablet: 'w-[768px] max-w-full',
                mobile: 'w-[390px] max-w-full',
            } [this.device];
        },
        init() {
            this.onMessage = (event) => {
                if (event.origin !== window.location.origin || !event.data || !event
                    .data.cmsBuilder) {
                    return;
                }
                const data = event.data;
                if (data.cmsBuilder === 'select') {
                    this.$wire.selectWidget(data.widget);
                } else if (data.cmsBuilder === 'add') {
                    this.$wire.openPicker(data.region);
                } else if (data.cmsBuilder === 'region') {
                    this.$wire.selectRegion(data.region);
                } else if (data.cmsBuilder === 'remove') {
                    this.confirmRemove(data.widget, data.label);
                } else if (data.cmsBuilder === 'changed') {
                    this.$wire.$refresh();
                }
            };
            window.addEventListener('message', this.onMessage);
        },
        destroy() {
            window.removeEventListener('message', this.onMessage);
        },
        confirmRemove(widget, label) {
            const texts = this.$root.dataset;
            this.$dispatch('ui-confirm', {
                title: texts.removeTitle,
                message: texts.removeMessage.replace(':widget', label || ''),
                confirmText: texts.removeConfirm,
                color: 'red',
                method: 'removeWidget',
                params: [String(widget)],
                component: this.$wire.$id,
            });
        },
        isDevice(device) {
            return this.device === device;
        },
        setDevice(event) {
            this.device = event.currentTarget.dataset.device;
        },
        reloadCanvas() {
            this.$refs.canvas.contentWindow.location.reload();
        },
        refreshCanvas() {
            this.$refs.canvas.contentWindow.postMessage({
                cmsBuilder: 'refresh'
            }, window.location.origin);
        },
    }));

    Alpine.data('cmsBuilderSlugForm', (pageName, autoSlug) => ({
        pageName,
        autoSlug,
        generateSlug(value) {
            return value.toLowerCase().replace(/[^a-z0-9\s-]/g, '').replace(/\s+/g, '-')
                .replace(/-+/g, '-')
                .trim();
        },
        handleTitleBlur(value) {
            if (this.autoSlug && !this.$wire.form.slug) {
                this.$wire.set('form.slug', this.generateSlug(value));
            }
        },
        stopAutoSlug() {
            this.autoSlug = false;
        },
    }));
});
