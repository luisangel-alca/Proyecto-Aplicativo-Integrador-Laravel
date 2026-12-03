@props(['name', 'label', 'type' => 'text', 'value' => null, 'required' => false, 'col' => 'col-md-6', 'ayuda' => null])
<div class="{{ $col }}">
    <label for="{{ $name }}" class="form-label {{ $required ? 'required' : '' }}">{{ $label }}</label>
    <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}"
           value="{{ $type === 'password' ? '' : old($name, $value) }}"
           {{ $required ? 'required' : '' }}
           {{ $attributes->merge(['class' => 'form-control'.($errors->has($name) ? ' is-invalid' : '')]) }}>
    @error($name)<div class="invalid-feedback">{{ $message }}</div>@enderror
    @if ($ayuda)<div class="form-text">{{ $ayuda }}</div>@endif
</div>
