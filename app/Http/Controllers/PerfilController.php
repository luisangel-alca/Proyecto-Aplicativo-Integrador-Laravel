<?php

namespace App\Http\Controllers;

use App\Http\Requests\CambiarPasswordRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PerfilController extends Controller
{
    public function edit(): View
    {
        return view('perfil.edit', ['usuario' => auth()->user()]);
    }

    public function updatePassword(CambiarPasswordRequest $request): RedirectResponse
    {
        $request->user()->update(['password' => $request->input('password')]);

        return back()->with('success', 'Contraseña actualizada correctamente.');
    }
}
