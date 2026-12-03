@props(['name', 'label', 'opciones', 'value' => null, 'texto' => 'descripcion', 'required' => false, 'col' => 'col-md-6', 'vacio' => 'Seleccione...'])
<div class="{{ $col }}">
    <label for="{{ $name }}" class="form-label {{ $required ? 'required' : '' }}">{{ $label }}</label>
    <select id="{{ $name }}" name="{{ $name }}" {{ $required ? 'required' : '' }}
        {{ $attributes->merge(['class' => 'form-select'.($errors->has($name) ? ' is-invalid' : '')]) }}>
        <option value="">{{ $vacio }}</option>
        @foreach ($opciones as $opcion)
            <option value="{{ $opcion->id }}" @selected(old($name, $value) == $opcion->id)>
                {{ is_callable($texto) ? $texto($opcion) : $opcion->{$texto} }}
            </option>
        @endforeach
    </select>
    @error($name)<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
