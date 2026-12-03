<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesPermisosSeeder extends Seeder
{
    /** Permisos agrupados por módulo. */
    public const PERMISOS = [
        'Dashboard' => ['dashboard.ver'],
        'Clientes' => ['clientes.ver', 'clientes.crear', 'clientes.editar', 'clientes.eliminar'],
        'Proveedores' => ['proveedores.ver', 'proveedores.crear', 'proveedores.editar', 'proveedores.eliminar'],
        'Artículos' => ['articulos.ver', 'articulos.crear', 'articulos.editar', 'articulos.eliminar', 'articulos.ver-costos'],
        'Inventario' => ['inventario.ver', 'inventario.actualizar'],
        'Facturación' => ['facturas.ver', 'facturas.ver-todas', 'facturas.crear', 'facturas.anular'],
        'Devoluciones' => ['devoluciones.ver', 'devoluciones.crear'],
        'Consultas y reportes' => ['reportes.ventas', 'reportes.inventario', 'reportes.exportar'],
        'Catálogos' => ['catalogos.gestionar'],
        'Seguridad' => ['usuarios.gestionar', 'roles.gestionar'],
    ];

    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        foreach (collect(self::PERMISOS)->flatten() as $permiso) {
            Permission::firstOrCreate(['name' => $permiso, 'guard_name' => 'web']);
        }

        Role::firstOrCreate(['name' => 'Administrador', 'guard_name' => 'web'])
            ->syncPermissions(Permission::all());

        Role::firstOrCreate(['name' => 'Vendedor', 'guard_name' => 'web'])->syncPermissions([
            'dashboard.ver',
            'clientes.ver', 'clientes.crear', 'clientes.editar',
            'articulos.ver',
            'facturas.ver', 'facturas.crear',
            'devoluciones.ver', 'devoluciones.crear',
            'reportes.ventas',
        ]);

        Role::firstOrCreate(['name' => 'Almacenero', 'guard_name' => 'web'])->syncPermissions([
            'dashboard.ver',
            'proveedores.ver', 'proveedores.crear', 'proveedores.editar',
            'articulos.ver', 'articulos.crear', 'articulos.editar', 'articulos.ver-costos',
            'inventario.ver', 'inventario.actualizar',
            'reportes.inventario', 'reportes.exportar',
        ]);
    }
}
