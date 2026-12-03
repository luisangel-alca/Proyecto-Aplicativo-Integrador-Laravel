<?php

use App\Http\Controllers\ArticuloController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DevolucionController;
use App\Http\Controllers\FacturaController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\RolController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// ---------- Autenticación ----------
Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/', DashboardController::class)->name('dashboard');

    Route::get('perfil', [PerfilController::class, 'edit'])->name('perfil.edit');
    Route::put('perfil/password', [PerfilController::class, 'updatePassword'])->name('perfil.password');

    // ---------- Archivos (maestros) ----------
    Route::get('clientes/buscar', [ClienteController::class, 'buscar'])->name('clientes.buscar');
    Route::get('clientes/exportar', [ClienteController::class, 'exportar'])->name('clientes.exportar');
    Route::resource('clientes', ClienteController::class);

    Route::get('proveedores/exportar', [ProveedorController::class, 'exportar'])->name('proveedores.exportar');
    Route::resource('proveedores', ProveedorController::class)->parameters(['proveedores' => 'proveedor']);

    Route::get('articulos/buscar', [ArticuloController::class, 'buscar'])->name('articulos.buscar');
    Route::get('articulos/exportar', [ArticuloController::class, 'exportar'])->name('articulos.exportar');
    Route::resource('articulos', ArticuloController::class);

    // ---------- Inventario (actualizar stock) ----------
    Route::get('inventario', [InventarioController::class, 'index'])->name('inventario.index');
    Route::get('inventario/movimiento', [InventarioController::class, 'create'])->name('inventario.create');
    Route::post('inventario/movimiento', [InventarioController::class, 'store'])->name('inventario.store');
    Route::get('inventario/kardex/{articulo}', [InventarioController::class, 'kardex'])->name('inventario.kardex');

    // ---------- Procesos: facturación y devoluciones ----------
    Route::resource('facturas', FacturaController::class)->only(['index', 'create', 'store', 'show']);
    Route::get('facturas/{factura}/pdf', [FacturaController::class, 'pdf'])->name('facturas.pdf');
    Route::post('facturas/{factura}/anular', [FacturaController::class, 'anular'])->name('facturas.anular');

    Route::get('devoluciones', [DevolucionController::class, 'index'])->name('devoluciones.index');
    Route::get('facturas/{factura}/devolucion', [DevolucionController::class, 'create'])->name('devoluciones.create');
    Route::post('facturas/{factura}/devolucion', [DevolucionController::class, 'store'])->name('devoluciones.store');

    // ---------- Consultas y reportes ----------
    Route::get('reportes', [ReporteController::class, 'index'])->name('reportes.index');
    Route::get('reportes/ventas', [ReporteController::class, 'ventas'])->name('reportes.ventas');
    Route::get('reportes/mas-vendidos', [ReporteController::class, 'masVendidos'])->name('reportes.mas-vendidos');
    Route::get('reportes/inventario', [ReporteController::class, 'inventario'])->name('reportes.inventario');

    // ---------- Administración ----------
    Route::middleware('permission:catalogos.gestionar')->group(function () {
        Route::get('catalogos/{catalogo}', [CatalogoController::class, 'index'])->name('catalogos.index');
        Route::post('catalogos/{catalogo}', [CatalogoController::class, 'store'])->name('catalogos.store');
        Route::put('catalogos/{catalogo}/{id}', [CatalogoController::class, 'update'])->name('catalogos.update');
        Route::delete('catalogos/{catalogo}/{id}', [CatalogoController::class, 'destroy'])->name('catalogos.destroy');
    });

    Route::resource('usuarios', UserController::class)->except('show')
        ->parameters(['usuarios' => 'usuario'])
        ->middleware('permission:usuarios.gestionar');

    Route::middleware('permission:roles.gestionar')->group(function () {
        Route::get('roles', [RolController::class, 'index'])->name('roles.index');
        Route::get('roles/{rol}/editar', [RolController::class, 'edit'])->name('roles.edit');
        Route::put('roles/{rol}', [RolController::class, 'update'])->name('roles.update');
    });
});
