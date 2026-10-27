<form class="webms-field-filters" wire:submit="applyFieldFilters">
    @foreach ($filter->filterableFields() as $field)
        <div class="webms-field-filters__field" wire:key="field-filter-{{ $field->name }}">
            <label class="webms-field-filters__label">{{ $field->displayLabel() }}</label>
            @if ($isDate($field))
                <div class="webms-field-filters__range">
                    <x-webms::ui.datepicker class="webms-field-filters__input" wire:model="{{ $model($field, 'min') }}" :flatpickr="$datepickerConfig($field)" placeholder="{{ __('webms::labels.filter_min') }}" />
                    <x-webms::ui.datepicker class="webms-field-filters__input" wire:model="{{ $model($field, 'max') }}" :flatpickr="$datepickerConfig($field)" placeholder="{{ __('webms::labels.filter_max') }}" />
                </div>
            @elseif ($isRange($field))
                <div class="webms-field-filters__range">
                    <input class="webms-field-filters__input" type="number" step="any" wire:model="{{ $model($field, 'min') }}" placeholder="{{ __('webms::labels.filter_min') }}" />
                    <input class="webms-field-filters__input" type="number" step="any" wire:model="{{ $model($field, 'max') }}" placeholder="{{ __('webms::labels.filter_max') }}" />
                </div>
            @elseif ($isChoice($field))
                <select class="webms-field-filters__select" wire:model="{{ $model($field) }}">
                    <option value="">{{ __('webms::labels.filter_any') }}</option>
                    @foreach ($choices($field) as $choice)
                        <option value="{{ $choice['value'] }}">{{ $choice['label'] }}</option>
                    @endforeach
                </select>
            @elseif ($isMulti($field))
                <div class="webms-field-filters__choices">
                    @foreach ($choices($field) as $choice)
                        <label class="webms-field-filters__choice">
                            <input type="checkbox" value="{{ $choice['value'] }}" wire:model="{{ $model($field) }}" />
                            {{ $choice['label'] }}
                        </label>
                    @endforeach
                </div>
            @else
                <input class="webms-field-filters__input" type="text" wire:model="{{ $model($field) }}" />
            @endif
        </div>
    @endforeach

    @if ($filter->sortableFields()->isNotEmpty())
        <div class="webms-field-filters__field">
            <label class="webms-field-filters__label">{{ __('webms::labels.filter_sort_by') }}</label>
            <div class="webms-field-filters__range">
                <select class="webms-field-filters__select" wire:model="sort">
                    <option value="">{{ __('webms::labels.filter_sort_default') }}</option>
                    @foreach ($filter->sortableFields() as $field)
                        <option value="{{ $field->name }}">{{ $field->displayLabel() }}</option>
                    @endforeach
                </select>
                <select class="webms-field-filters__select" wire:model="dir">
                    <option value="asc">{{ __('webms::labels.filter_ascending') }}</option>
                    <option value="desc">{{ __('webms::labels.filter_descending') }}</option>
                </select>
            </div>
        </div>
    @endif

    <div class="webms-field-filters__actions">
        <button class="webms-field-filters__button" type="submit">{{ __('webms::labels.apply_filters') }}</button>
        <button class="webms-field-filters__reset" type="button" wire:click="resetFieldFilters">{{ __('webms::labels.reset_filters') }}</button>
    </div>
</form>
