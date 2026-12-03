<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $usuarios = User::with('roles')
            ->when($request->filled('buscar'), fn ($q) => $q->where('name', 'like', '%'.$request->input('buscar').'%')
                ->orWhere('email', 'like', '%'.$request->input('buscar').'%'))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('usuarios.index', compact('usuarios'));
    }

    public function create(): View
    {
        return view('usuarios.create', ['usuario' => new User(['activo' => true]), 'roles' => Role::orderBy('name')->get()]);
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $usuario = User::create($request->safe()->only(['name', 'email', 'password']) + ['activo' => $request->boolean('activo')]);
        $usuario->syncRoles([$request->input('rol')]);

        return redirect()->route('usuarios.index')->with('success', 'Usuario creado correctamente.');
    }

    public function edit(User $usuario): View
    {
        return view('usuarios.edit', ['usuario' => $usuario, 'roles' => Role::orderBy('name')->get()]);
    }

    public function update(UserRequest $request, User $usuario): RedirectResponse
    {
        if ($usuario->is($request->user()) && (! $request->boolean('activo') || $request->input('rol') !== 'Administrador')) {
            return back()->with('error', 'No puede desactivarse ni quitarse el rol de Administrador a sí mismo.');
        }

        $datos = $request->safe()->only(['name', 'email']) + ['activo' => $request->boolean('activo')];
        if ($request->filled('password')) {
            $datos['password'] = $request->input('password');
        }
        $usuario->update($datos);
        $usuario->syncRoles([$request->input('rol')]);

        return redirect()->route('usuarios.index')->with('success', 'Usuario actualizado correctamente.');
    }

    public function destroy(Request $request, User $usuario): RedirectResponse
    {
        if ($usuario->is($request->user())) {
            return back()->with('error', 'No puede desactivar su propia cuenta.');
        }

        // Los usuarios no se borran porque están ligados a facturas: se desactivan.
        $usuario->update(['activo' => ! $usuario->activo]);

        return back()->with('success', $usuario->activo ? 'Usuario activado.' : 'Usuario desactivado.');
    }
}
