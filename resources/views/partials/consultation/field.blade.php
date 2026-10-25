{{-- Floating-label text field. $name, $label, $type, optional $attrs (extra HTML attributes), $wide (spans both columns). --}}
@php($id = 'req-'.$name)
<div @class(['req-field', 'req-field--wide' => $wide ?? false])>
    <label @class(['field', 'field--area' => ($type ?? 'text') === 'textarea', 'is-invalid' => $errors->has($name)]) for="{{ $id }}">
        @if (($type ?? 'text') === 'textarea')
            <textarea class="field__input" id="{{ $id }}" name="{{ $name }}" placeholder=" " rows="4"
                @if ($errors->has($name)) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif {!! $attrs ?? '' !!}>{{ old($name) }}</textarea>
        @else
            <input class="field__input" id="{{ $id }}" type="{{ $type ?? 'text' }}" name="{{ $name }}" value="{{ old($name) }}" placeholder=" "
                @if ($errors->has($name)) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif {!! $attrs ?? '' !!}>
        @endif
        <span class="field__label">{{ $label }}</span>
    </label>
    @error($name)
        <p class="field__error" id="{{ $id }}-error">{{ $message }}</p>
    @enderror
</div>
