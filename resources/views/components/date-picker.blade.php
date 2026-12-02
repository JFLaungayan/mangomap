@props([
    'name',
    'label',
    'value' => '',
    'required' => false,
    'minDate' => null,
    'placeholder' => 'Select date',
    'wrapperClass' => 'mb-3',
    'labelClass' => 'form-label fw-semibold',
])

<div class="{{ $wrapperClass }}">

    <label
        for="{{ $name }}"
        class="{{ $labelClass }}"
    >
        {{ $label }}
    </label>

    <input
        type="text"
        id="{{ $name }}"
        name="{{ $name }}"
        value="{{ $value }}"
        placeholder="{{ $placeholder }}"
        autocomplete="off"
        data-date-picker
        @if ($minDate)
            data-min-date="{{ $minDate }}"
        @endif
        @required($required)
        {{ $attributes->merge([
            'class' => 'form-control' . ($errors->has($name) ? ' is-invalid' : '')
        ]) }}
    >

    @error($name)
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

</div>
