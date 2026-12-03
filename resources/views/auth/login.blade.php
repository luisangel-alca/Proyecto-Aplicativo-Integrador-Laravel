<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar sesión | {{ config('app.name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('img/logo-dsi.png') }}">
    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
<div class="login-page">
    <div class="login-side">
        <div class="d-flex align-items-center gap-3 mb-4">
            <img src="{{ asset('img/logo-instituto.png') }}" alt="IESTP Pedro P. Díaz" height="80">
            <img src="{{ asset('img/logo-dsi.png') }}" alt="DSI" height="72">
        </div>
        <h1>Sistema de Facturación<br>y Control de Inventarios</h1>
        <p class="lead opacity-75 mt-3" style="max-width: 520px">
            Registre clientes, artículos y proveedores, emita facturas con cálculo automático del IGV
            y mantenga el stock de su almacén siempre actualizado.
        </p>
        <div class="d-flex gap-4 mt-4 opacity-75 small">
            <span><i class="bi bi-receipt me-1"></i>Facturación</span>
            <span><i class="bi bi-box-seam me-1"></i>Inventario</span>
            <span><i class="bi bi-file-earmark-pdf me-1"></i>Reportes PDF / Excel</span>
        </div>
    </div>

    <div class="login-box shadow-lg">
        <div class="text-center mb-4">
            <img src="{{ asset('img/logo-dsi.png') }}" alt="DSI" height="64" class="mb-2">
            <h2 class="h4 fw-bold mb-1">Bienvenido</h2>
            <p class="text-muted mb-0">Ingrese sus credenciales para continuar</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success py-2 small">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('login.store') }}" novalidate>
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">Correo electrónico</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" autofocus required
                           class="form-control @error('email') is-invalid @enderror" placeholder="usuario@facturacion.test">
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Contraseña</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" id="password" required
                           class="form-control @error('password') is-invalid @enderror" placeholder="••••••••">
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label" for="remember">Mantener sesión iniciada</label>
            </div>
            <button class="btn btn-primary w-100 py-2 fw-semibold">
                <i class="bi bi-box-arrow-in-right me-1"></i> Ingresar
            </button>
        </form>

        <p class="text-center text-muted small mt-4 mb-0">
            IESTP "Pedro P. Díaz" · Arequipa<br>Desarrollo de Sistemas de Información
        </p>
    </div>
</div>
</body>
</html>
