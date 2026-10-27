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
