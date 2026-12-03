<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

/**
 * Autenticación de la API mediante tokens de Laravel Sanctum.
 */
class AuthController extends Controller
{
    public function login(LoginRequest $request): JsonResponse
    {
        $usuario = User::where('email', $request->input('email'))->first();

        if (! $usuario || ! $usuario->activo || ! Hash::check($request->input('password'), $usuario->password)) {
            return response()->json(['message' => 'Credenciales incorrectas o usuario inactivo.'], 401);
        }

        $token = $usuario->createToken($request->input('dispositivo', 'api'))->plainTextToken;

        return response()->json([
            'token' => $token,
            'tipo' => 'Bearer',
            'usuario' => ['id' => $usuario->id, 'nombre' => $usuario->name, 'rol' => $usuario->rol],
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        $u = $request->user();

        return response()->json([
            'id' => $u->id, 'nombre' => $u->name, 'email' => $u->email,
            'rol' => $u->rol, 'permisos' => $u->getAllPermissions()->pluck('name'),
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Sesión cerrada.']);
    }
}
