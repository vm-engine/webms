/**
 * vm-engine/webms admin: Alpine.data() registrations for the <x-webms::ui.*> kit
 * (ported from vm-engine/synapse's synapse-components.js) plus the CMS admin
 * helpers. Loaded by the admin layout before Livewire starts Alpine.
 *
 * Values from Blade reach these through x-data arguments as json_encode()d
 * literals: the CSP-safe Alpine build has no JSON global, so never @js() there.
 * The datepicker uses window.flatpickr (vendored, loaded by the layout).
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

const registerWebmsAdmin = () => {
    Alpine.data('webmsAdvSelect', (preload, multiple, searchMethod, loadMethod, wireModel, labelField,
        valueField,
        staticOptions, minSearchLength, isLive, allowCreate, autoLoad, disabled) => ({
        search: '',
        results: [],
        selected: preload,
        multiple,
        open: false,
        searchMethod,
        loadMethod,
        wireModel,
        labelField,
        valueField,
        staticOptions,
        minSearchLength,
        isLive,
        allowCreate,
        autoLoad,
        disabled,

        async init() {
            if (this.autoLoad && this.selected.length === 0) {
                await this.loadInitialValues();
            }

            if (this.selected && this.selected.length > 0) {
                this.syncWithWire();
            }

            Livewire.interceptMessage(({
                onSuccess
            }) => {
                onSuccess(() => {
                    if (document.activeElement === this.$refs.search &&
                        this.search
                        .length > 0) {
                        this.open = true;
                    }
                });
            });

            window.addEventListener('reset-tag-input', () => {
                this.clearSelection();
            });
        },

        async loadInitialValues() {
            if (!this.$wire) return;

            try {
                const currentValue = this.$wire.get(this.wireModel);

                if (currentValue === null || currentValue === undefined || (Array
                        .isArray(
                            currentValue) && currentValue.length === 0)) {
                    return;
                }

                const values = Array.isArray(currentValue) ? currentValue : [
                    currentValue
                ];

                const foundInStatic = [];
                for (const val of values) {
                    const found = this.staticOptions.find(o => o[this.valueField] ==
                        val);
                    if (found) {
                        foundInStatic.push(found);
                    }
                }

                if (foundInStatic.length === values.length) {
                    this.selected = foundInStatic;
                    return;
                }

                if (this.loadMethod && this.$wire?.call) {
                    const loaded = await this.$wire.call(this.loadMethod, this
                        .multiple ? values :
                        values[0]);

                    if (loaded) {
                        this.selected = Array.isArray(loaded) ? loaded : [loaded];
                        return;
                    }
                }

                this.selected = values.map(val => ({
                    [this.valueField]: val,
                    [this.labelField]: val
                }));
            } catch (e) {
                console.error('Error loading initial values:', e);
            }
        },

        focusInput() {
            if (this.disabled) return;
            this.open = true;
            this.$nextTick(() => this.$refs.search?.focus());
        },

        toggleOpen() {
            if (this.disabled) return;
            if (this.open) {
                this.open = false;
                this.$refs.search?.blur();
            } else {
                this.focusInput();
            }
        },

        async fetch() {
            const query = this.search.toLowerCase();

            let staticResults = this.staticOptions.filter(o =>
                o[this.labelField].toLowerCase().includes(query)
            );

            if (this.searchMethod && query.length > this.minSearchLength && this.$wire
                ?.call) {
                try {
                    const res = await this.$wire.call(this.searchMethod, this.search);
                    const remoteResults = Array.isArray(res) ? res : [];
                    const merged = [...staticResults];
                    for (const r of remoteResults) {
                        if (!merged.find(o => o[this.valueField] == r[this
                                .valueField])) {
                            merged.push(r);
                        }
                    }
                    this.results = merged;
                } catch (e) {
                    console.error('search error', e);
                    this.results = staticResults;
                }
            } else {
                this.results = staticResults;
            }
        },

        /** Indents a tree option by its `depth` (0 = top level); the label itself stays bare. */
        optionIndent(item) {
            const depth = Number(item.depth) || 0;
            return depth > 0 ? { paddingInlineStart: `${0.5 + depth}rem` } : {};
        },

        select(item) {
            if (this.multiple) {
                if (!this.selected.find(i => i[this.valueField] == item[this.valueField])) {
                    this.selected.push(item);
                }
            } else {
                this.selected = [item];
                this.$refs.search.blur();
            }
            this.search = '';
            this.results = [];
            this.open = false;
            this.syncWithWire();
        },

        createNew() {
            if (!this.allowCreate || !this.search.trim()) return;

            const newItem = {
                [this.valueField]: this.search.trim(),
                [this.labelField]: this.search.trim()
            };

            this.staticOptions.push(newItem);
            this.select(newItem);
        },

        handleKeydown(e) {
            if (e.key === 'Enter' && this.allowCreate && this.search.trim() && this.results
                .length === 0) {
                e.preventDefault();
                this.createNew();
            }
            if (e.key === 'Escape') {
                this.open = false;
                this.$refs.search.blur();
            }
        },

        remove(index) {
            this.selected.splice(index, 1);
            this.syncWithWire();
        },

        clearSelection() {
            this.selected = [];
            this.syncWithWire();
            this.focusInput();
        },

        syncWithWire() {
            if (!this.$wire) return;

            const ids = this.selected.map(i => i[this.valueField]);

            if (!this._initialized) {
                this._initialized = true;
                if (ids.length === 0) return;
            }

            this.$wire.set(this.wireModel, this.multiple ? ids : (ids.length > 0 ? ids[0] :
                    null), this
                .isLive);
        },
    }));

    Alpine.data('webmsConfirmDialog', (defaults) => ({
        show: false,
        defaults,
        title: defaults.title,
        message: defaults.message,
        confirmText: defaults.confirmText,
        cancelText: defaults.cancelText,
        confirmColor: defaults.confirmColor,
        icon: defaults.icon,
        onConfirm: null,
        onCancel: null,
        wireMethod: null,
        wireParams: null,
        wireComponent: null,
        open(data) {
            this.title = data.title || this.defaults.title;
            this.message = data.message || this.defaults.message;
            this.confirmText = data.confirmText || this.defaults.confirmText;
            this.cancelText = data.cancelText || this.defaults.cancelText;
            this.confirmColor = data.confirmColor || this.defaults.confirmColor;
            this.icon = data.icon || this.defaults.icon;
            this.onConfirm = data.onConfirm || null;
            this.onCancel = data.onCancel || null;
            this.wireMethod = data.wireMethod || null;
            this.wireParams = data.wireParams || null;
            this.wireComponent = data.wireComponent || null;
            this.show = true;
        },
        close() {
            this.show = false;
        },
        confirm() {
            if (this.wireMethod && this.wireComponent) {
                const component = Livewire.find(this.wireComponent);
                if (component && typeof component[this.wireMethod] === 'function') {
                    if (this.wireParams && Array.isArray(this.wireParams)) {
                        component[this.wireMethod](...this.wireParams);
                    } else {
                        component[this.wireMethod]();
                    }
                }
            } else if (this.onConfirm && typeof this.onConfirm === 'function') {
                this.onConfirm();
            }
        },
        cancel() {
            if (this.onCancel && typeof this.onCancel === 'function') {
                this.onCancel();
            }
            this.close();
        }
    }));

    Alpine.data('webmsModal', (name) => ({
        show: false,
        open() {
            this.show = true;
            // Focus the first [autofocus] field once visible: HTML autofocus only
            // fires on page load, and CSP attributes can't hold a $nextTick callback.
            this.$nextTick(() => this.$el.querySelector('[autofocus]')?.focus());
        },
        close() {
            if (!this.show) return;
            this.show = false;
            this.$dispatch('closed-modal-' + name);
        }
    }));

    Alpine.data('webmsToastrNotification', (notification, displayDuration, removeNotification) => ({
        isVisible: false,
        timeout: null,
        init() {
            this.$nextTick(() => {
                this.isVisible = true;
            });
            this.timeout = setTimeout(() => {
                this.isVisible = false;
                removeNotification(notification.id);
            }, displayDuration);
        },
        pause() {
            clearTimeout(this.timeout);
        },
        resume() {
            this.timeout = setTimeout(() => {
                this.isVisible = false;
                removeNotification(notification.id);
            }, displayDuration);
        },
        dismiss() {
            this.isVisible = false;
            removeNotification(notification.id);
        },
        dismissDelayed(delay = 400) {
            this.isVisible = false;
            setTimeout(() => removeNotification(notification.id), delay);
        },
    }));

    Alpine.data('webmsToastrRoot', (flashNotifications) => ({
        notifications: [],
        displayDuration: 8000,
        soundEffect: false,

        init() {
            // Children call removeNotification() without a receiver; under the CSP
            // evaluator `this` would be the merged scope, where any Alpine.data()
            // registered as "notifications" shadows this component's array.
            this.removeNotification = this.removeNotification.bind(this);
        },

        initFlashNotifications() {
            flashNotifications.forEach((notification) => this.addNotification(
                notification));
        },

        handleNotifyEvent(event) {
            const detail = Array.isArray(event.detail) ? event.detail[0] : event.detail;
            this.addNotification({
                variant: detail.variant,
                sender: detail.sender,
                title: detail.title,
                message: detail.message,
            });
        },

        addNotification({
            variant = 'info',
            sender = null,
            title = null,
            message = null
        }) {
            const id = Date.now()
            const notification = {
                id,
                variant,
                sender,
                title,
                message
            }

            // Keep only the most recent 20 notifications
            if (this.notifications.length >= 20) {
                this.notifications.splice(0, this.notifications.length - 19)
            }

            // Add the new notification to the notifications stack
            this.notifications.push(notification)

            if (this.soundEffect) {
                // Play the notification sound
                const notificationSound = new Audio(
                    'https://res.cloudinary.com/ds8pgw1pf/video/upload/v1728571480/penguinui/component-assets/sounds/ding.mp3'
                )
                notificationSound.play().catch((error) => {
                    console.error('Error playing the sound:', error)
                })
            }
        },
        removeNotification(id) {
            setTimeout(() => {
                this.notifications = this.notifications.filter(
                    (notification) => notification.id !== id,
                )
            }, 400);
        },
    }));

    Alpine.data('webmsTogglerInline', (checkedValue) => ({
        active: checkedValue,
        init() {
            this.active = this.$el.dataset.checked === 'true';
            new MutationObserver(() => {
                this.active = this.$el.dataset.checked === 'true';
            }).observe(this.$el, {
                attributes: true,
                attributeFilter: ['data-checked']
            });
        }
    }));

    Alpine.data('webmsToggler', (initialActive) => ({
        active: initialActive,
    }));

    /** <x-webms::ui.drawer name="…">: owns its `drawerOpen`, opened/closed by window events bound in the view. */
    Alpine.data('webmsDrawer', () => ({
        drawerOpen: false,
    }));
};

if (window.Alpine) {
    registerWebmsAdmin();
} else {
    document.addEventListener('alpine:init', registerWebmsAdmin);
}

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

// <x-webms::ui.datepicker>: flatpickr bound to a Livewire property. Shared by the
// admin and frontend bundles; flatpickr itself is loaded by the component's @assets.
// Block-scoped so it can be concatenated with files that declare their own onAlpine.
{
    const register = () => {
        Alpine.data('webmsDatepicker', (initialValue, flatpickrOptions) => ({
            flatpickrInstance: null,
            value: initialValue,
            init() {
                this.flatpickrInstance = window.flatpickr(this.$el, Object.assign({}, flatpickrOptions, {
                    defaultDate: this.value || null,
                    onChange: (selectedDates, dateStr, instance) => {
                        this.value = dateStr;
                    }
                }));
                this.$watch('value', (val) => {
                    if (this.flatpickrInstance && val !== this.flatpickrInstance.input
                        .value) {
                        this.flatpickrInstance.setDate(val || null, false);
                    }
                });
            }
        }));
    };

    window.Alpine ? register() : document.addEventListener('alpine:init', register);
}

// CMS admin helpers. SortableJS (drag-and-drop reordering) is vendored and loaded by the
// admin layout as window.Sortable.

// alpine:init fires once per full page load. After a wire:navigate from another layout this entry
// loads with Alpine already running, so register right away when it is.
const onAlpine = (register) => (window.Alpine ? register() : document.addEventListener('alpine:init', register));

// File-manager buttons for <x-webms::ui.rte extension="webms-fm"> (see <x-webms::jodit>).
// The image/file/video buttons open the vm-engine/file-manager picker instead of Jodit's own
// uploader, so uploads stay under FM's permissions and storage.
onAlpine(() => {
    if (!window.webmsRte) return;

    window.webmsRte.extend('webms-fm', (rte, config) => {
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

// Upload buttons for <x-webms::ui.rte extension="webms-upload"> (used when
// vm-engine/file-manager is not enabled). Jodit's own uploader posts to WebMS's
// editor upload endpoint, which answers in Jodit's native format.
onAlpine(() => {
    if (!window.webmsRte) return;

    window.webmsRte.extend('webms-upload', (rte, config) => ({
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
            const error = this.$root.querySelector('.form-error');
            const summary = this.$root.querySelector('[data-webms-error-summary]');
            if (!error) {
                if (!summary) {
                    return false;
                }
                summary.scrollIntoView({ block: 'start', behavior: 'smooth' });
                summary.focus({ preventScroll: true });
                return true;
            }
            const collapsible = error.closest('.webms-panel[x-data]');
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
            this.$dispatch('webms-confirm', {
                title: texts.removeTitle,
                message: texts.removeMessage.replace(':widget', label || ''),
                confirmText: texts.removeConfirm,
                cancelText: texts.removeCancel,
                confirmColor: 'danger',
                icon: 'ph ph-trash',
                wireMethod: 'removeWidget',
                wireParams: [String(widget)],
                wireComponent: this.$wire.$id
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
