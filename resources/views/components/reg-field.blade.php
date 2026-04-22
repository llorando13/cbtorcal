{{-- resources/views/components/reg-field.blade.php
     Uso: <x-reg-field name="campo" label="Etiqueta" placeholder="..." required />
--}}
@props([
    'name',
    'label',
    'type'        => 'text',
    'placeholder' => '',
    'required'    => false,
    'autofocus'   => false,
    'pattern'     => null,
    'title'       => null,
])

<div class="field-group {{ $attributes->get('class', '') }}">
    <label for="{{ $name }}" class="field-label">
        {{ $label }}
        @if($required)
            <span class="text-orange-400">*</span>
        @endif
    </label>
    <input
        id="{{ $name }}"
        name="{{ $name }}"
        type="{{ $type }}"
        placeholder="{{ $placeholder }}"
        value="{{ old($name) }}"
        {{ $required  ? 'required'  : '' }}
        {{ $autofocus ? 'autofocus' : '' }}
        @if($pattern) pattern="{{ $pattern }}" @endif
        @if($title)   title="{{ $title }}"     @endif
        class="field-input"
    >
</div>
