<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Inicio') | {{ config('app.name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('img/logo-dsi.png') }}">
    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
<div class="app-wrapper">
    @include('partials.sidebar')

    <div class="main">
        <header class="topbar">
            <button class="btn btn-light d-lg-none" type="button" onclick="document.querySelector('.sidebar').classList.toggle('show')">
                <i class="bi bi-list"></i>
            </button>
            <div class="d-none d-md-block text-muted small">
                <i class="bi bi-calendar3 me-1"></i>{{ now()->translatedFormat('l, d \d\e F \d\e Y') }}
            </div>
            <div class="dropdown">
                <a href="#" class="d-flex align-items-center gap-2 text-decoration-none text-dark dropdown-toggle" data-bs-toggle="dropdown">
                    <span class="avatar">{{ mb_substr(auth()->user()->name, 0, 1) }}</span>
                    <span class="d-none d-sm-block lh-sm">
                        <strong class="d-block small">{{ auth()->user()->name }}</strong>
                        <span class="badge bg-soft-primary">{{ auth()->user()->rol }}</span>
                    </span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                    <li><a class="dropdown-item" href="{{ route('perfil.edit') }}"><i class="bi bi-person-gear me-2"></i>Mi perfil</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Cerrar sesión</button>
                        </form>
                    </li>
                </ul>
            </div>
        </header>

        <main class="content">
            @include('partials.alertas')
            @yield('content')
        </main>

        <footer class="footer d-flex justify-content-between flex-wrap gap-2">
            <span>&copy; {{ date('Y') }} IESTP "Pedro P. Díaz" — Desarrollo de Sistemas de Información</span>
            <span>Desarrollo Web Integrado · Laravel {{ app()->version() }}</span>
        </footer>
    </div>
</div>

<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script>
    // Confirmación antes de eliminar o anular
    document.addEventListener('submit', function (e) {
        const msg = e.target.dataset.confirm;
        if (msg && !confirm(msg)) e.preventDefault();
    });
</script>
@stack('scripts')
</body>
</html>
