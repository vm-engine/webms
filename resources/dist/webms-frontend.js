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

// vm-engine/webms public Alpine components. Built into resources/dist/webms-frontend.js
// (with webms-datepicker.js) and loaded by the frontend layout.

// alpine:init fires once per full page load. After a wire:navigate from another layout this entry
// loads with Alpine already running, so register right away when it is.
const onAlpine = (register) => (window.Alpine ? register() : document.addEventListener('alpine:init', register));

// <livewire:webms::frontend.search-box> — open/close and keyboard navigation
// over the server-rendered [role=option] items (CSP build: views call methods).
onAlpine(() => {
    Alpine.data('cmsSearchBox', (listId) => ({
        open: false,
        active: -1,
        options() {
            return this.$refs.list ? Array.from(this.$refs.list.querySelectorAll('[role=option]')) : [];
        },
        show() {
            this.open = true;
        },
        close() {
            this.open = false;
            this.active = -1;
        },
        move(step) {
            const options = this.options();
            if (options.length === 0) {
                return;
            }
            this.open = true;
            this.active = (this.active + step + options.length) % options.length;
            options[this.active].scrollIntoView({ block: 'nearest' });
        },
        activeId() {
            const option = this.options()[this.active];
            return option ? option.id : '';
        },
        choose(event) {
            const option = this.options()[this.active];
            const link = option ? option.querySelector('a') : null;
            if (link) {
                event.preventDefault();
                window.location.href = link.href;
            }
        },
    }));
});

// Page builder canvas: renders inside the frontend layout (in the editor's iframe) and
// talks to the editor shell through postMessage.
onAlpine(() => {
    Alpine.data('cmsBuilderCanvas', () => ({
        init() {
            this.onMessage = (event) => {
                if (event.origin === window.location.origin && event.data && event.data
                    .cmsBuilder === 'refresh') {
                    this.$wire.$refresh();
                }
            };
            window.addEventListener('message', this.onMessage);
            // Keep the editor in place: widget links must not navigate the iframe.
            this.$el.addEventListener('click', (event) => {
                if (event.target.closest('a')) {
                    event.preventDefault();
                }
            }, true);
        },
        destroy() {
            window.removeEventListener('message', this.onMessage);
        },
        post(action, detail) {
            if (window.parent === window) {
                return;
            }
            window.parent.postMessage(Object.assign({
                cmsBuilder: action
            }, detail), window.location.origin);
        },
        select(event) {
            this.post('select', {
                widget: event.currentTarget.dataset.widget
            });
        },
        add(event) {
            this.post('add', {
                region: event.currentTarget.dataset.region
            });
        },
        // The shell confirms, then removes (the dialog covers the whole editor, not just the frame).
        remove(event) {
            this.post('remove', {
                widget: event.currentTarget.dataset.widget,
                label: event.currentTarget.dataset.label
            });
        },
        editRegion(event) {
            this.post('region', {
                region: event.currentTarget.dataset.region
            });
        },
        changed() {
            this.post('changed', {});
        },
    }));
});
