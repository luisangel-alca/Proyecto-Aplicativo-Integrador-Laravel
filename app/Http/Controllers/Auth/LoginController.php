<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        // Máximo 5 intentos fallidos por minuto para el mismo correo e IP.
        $llave = Str::lower($request->input('email')).'|'.$request->ip();
        if (RateLimiter::tooManyAttempts($llave, 5)) {
            $segundos = RateLimiter::availableIn($llave);
            throw ValidationException::withMessages([
                'email' => "Demasiados intentos. Intente nuevamente en {$segundos} segundos.",
            ]);
        }

        $credenciales = $request->only('email', 'password') + ['activo' => true];

        if (! Auth::attempt($credenciales, $request->boolean('remember'))) {
            RateLimiter::hit($llave);
            throw ValidationException::withMessages([
                'email' => 'Las credenciales no son correctas o el usuario está inactivo.',
            ]);
        }

        RateLimiter::clear($llave);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Sesión cerrada correctamente.');
    }
}
