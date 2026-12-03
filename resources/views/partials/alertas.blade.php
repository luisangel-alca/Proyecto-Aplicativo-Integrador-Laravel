@foreach (['success' => ['success', 'check-circle'], 'error' => ['danger', 'x-circle'], 'warning' => ['warning', 'exclamation-triangle']] as $clave => [$color, $icono])
    @if (session($clave))
        <div class="alert alert-{{ $color }} alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
            <i class="bi bi-{{ $icono }}-fill"></i>
            <div>{{ session($clave) }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
@endforeach

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <div class="d-flex gap-2 align-items-start">
            <i class="bi bi-exclamation-octagon-fill mt-1"></i>
            <div>
                <strong>Revise los datos ingresados:</strong>
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
