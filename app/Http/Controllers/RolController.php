<?php

namespace App\Http\Controllers;

use Database\Seeders\RolesPermisosSeeder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

/**
 * Matriz de roles y permisos editable por el administrador.
 */
class RolController extends Controller
{
    public function index(): View
    {
        return view('roles.index', [
            'roles' => Role::with('permissions')->withCount('users')->orderBy('id')->get(),
            'grupos' => RolesPermisosSeeder::PERMISOS,
        ]);
    }

    public function edit(Role $rol): View
    {
        return view('roles.edit', [
            'rol' => $rol->load('permissions'),
            'grupos' => RolesPermisosSeeder::PERMISOS,
        ]);
    }

    public function update(Request $request, Role $rol): RedirectResponse
    {
        if ($rol->name === 'Administrador') {
            return back()->with('error', 'El rol Administrador siempre conserva todos los permisos.');
        }

        $request->validate([
            'permisos' => ['array'],
            'permisos.*' => ['exists:permissions,name'],
        ]);

        $rol->syncPermissions($request->input('permisos', []));

        return redirect()->route('roles.index')->with('success', "Permisos del rol {$rol->name} actualizados.");
    }
}
