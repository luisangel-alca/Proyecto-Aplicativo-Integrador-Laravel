<div class="row g-3">
    <x-campo name="name" label="Nombre completo" :value="$usuario->name" required />
    <x-campo name="email" label="Correo electrónico" type="email" :value="$usuario->email" required />
    <x-campo name="password" label="Contraseña" type="password" :required="! $usuario->exists"
             :ayuda="$usuario->exists ? 'Dejar vacío para mantener la contraseña actual.' : 'Mínimo 8 caracteres, con letras y números.'" />
    <x-campo name="password_confirmation" label="Confirmar contraseña" type="password" :required="! $usuario->exists" />
    <div class="col-md-6">
        <label for="rol" class="form-label required">Rol</label>
        <select name="rol" id="rol" class="form-select @error('rol') is-invalid @enderror" required>
            @foreach ($roles as $rol)
                <option value="{{ $rol->name }}" @selected(old('rol', $usuario->rol) === $rol->name)>{{ $rol->name }}</option>
            @endforeach
        </select>
        @error('rol')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6 d-flex align-items-end">
        <input type="hidden" name="activo" value="0">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" role="switch" name="activo" value="1" id="activo" @checked(old('activo', $usuario->activo))>
            <label class="form-check-label" for="activo">Usuario activo (puede iniciar sesión)</label>
        </div>
    </div>
</div>
