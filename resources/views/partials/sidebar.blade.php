@php
    $item = fn ($ruta) => request()->routeIs($ruta) ? 'active' : '';
@endphp
<aside class="sidebar">
    <a href="{{ route('dashboard') }}" class="brand text-decoration-none">
        <img src="{{ asset('img/logo-dsi.png') }}" alt="DSI">
        <span>
            <strong>FactuSys</strong>
            <small>Facturación e Inventario</small>
        </span>
    </a>

    <nav class="nav flex-column pb-4">
        @can('dashboard.ver')
            <a class="nav-link {{ $item('dashboard') }}" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2"></i>Panel principal</a>
        @endcan

        @canany(['clientes.ver', 'proveedores.ver', 'articulos.ver'])
            <div class="menu-title">Archivos</div>
            @can('clientes.ver')
                <a class="nav-link {{ $item('clientes.*') }}" href="{{ route('clientes.index') }}"><i class="bi bi-people"></i>Clientes</a>
            @endcan
            @can('proveedores.ver')
                <a class="nav-link {{ $item('proveedores.*') }}" href="{{ route('proveedores.index') }}"><i class="bi bi-truck"></i>Proveedores</a>
            @endcan
            @can('articulos.ver')
                <a class="nav-link {{ $item('articulos.*') }}" href="{{ route('articulos.index') }}"><i class="bi bi-box-seam"></i>Artículos</a>
            @endcan
        @endcanany

        @canany(['facturas.crear', 'facturas.ver', 'devoluciones.ver', 'inventario.ver'])
            <div class="menu-title">Procesos</div>
            @can('facturas.crear')
                <a class="nav-link {{ $item('facturas.create') }}" href="{{ route('facturas.create') }}"><i class="bi bi-cart-plus"></i>Realizar venta</a>
            @endcan
            @can('facturas.ver')
                <a class="nav-link {{ request()->routeIs('facturas.*') && ! request()->routeIs('facturas.create') ? 'active' : '' }}" href="{{ route('facturas.index') }}"><i class="bi bi-receipt"></i>Facturas</a>
            @endcan
            @can('devoluciones.ver')
                <a class="nav-link {{ $item('devoluciones.*') }}" href="{{ route('devoluciones.index') }}"><i class="bi bi-arrow-counterclockwise"></i>Devoluciones</a>
            @endcan
            @can('inventario.ver')
                <a class="nav-link {{ $item('inventario.*') }}" href="{{ route('inventario.index') }}"><i class="bi bi-arrow-left-right"></i>Inventario / Stock</a>
            @endcan
        @endcanany

        @canany(['reportes.ventas', 'reportes.inventario'])
            <div class="menu-title">Consultas</div>
            <a class="nav-link {{ $item('reportes.*') }}" href="{{ route('reportes.index') }}"><i class="bi bi-bar-chart-line"></i>Consultas y reportes</a>
        @endcanany

        @canany(['catalogos.gestionar', 'usuarios.gestionar', 'roles.gestionar'])
            <div class="menu-title">Administración</div>
            @can('catalogos.gestionar')
                <a class="nav-link {{ $item('catalogos.*') }}" href="{{ route('catalogos.index', 'tipos-articulo') }}"><i class="bi bi-list-ul"></i>Catálogos</a>
            @endcan
            @can('usuarios.gestionar')
                <a class="nav-link {{ $item('usuarios.*') }}" href="{{ route('usuarios.index') }}"><i class="bi bi-person-badge"></i>Usuarios</a>
            @endcan
            @can('roles.gestionar')
                <a class="nav-link {{ $item('roles.*') }}" href="{{ route('roles.index') }}"><i class="bi bi-shield-lock"></i>Roles y permisos</a>
            @endcan
        @endcanany
    </nav>
</aside>
