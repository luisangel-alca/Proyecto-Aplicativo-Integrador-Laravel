<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 - Acceso denegado</title>
    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body class="d-flex align-items-center justify-content-center" style="min-height:100vh">
    <div class="text-center p-4">
        <i class="bi bi-shield-x text-primary" style="font-size:4rem"></i>
        <h1 class="display-4 fw-bold mt-2">403</h1>
        <h2 class="h4">Acceso denegado</h2>
        <p class="text-muted" style="max-width:420px">{{ $exception->getMessage() ?: 'No tiene permiso para acceder a esta sección. Si cree que es un error, comuníquese con el administrador.' }}</p>
        <a href="{{ url('/') }}" class="btn btn-primary mt-2"><i class="bi bi-house me-1"></i>Volver al inicio</a>
    </div>
</body>
</html>
