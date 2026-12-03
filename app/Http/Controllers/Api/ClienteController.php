<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ClienteRequest;
use App\Http\Resources\ClienteResource;
use App\Models\Cliente;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class ClienteController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:clientes.ver', only: ['index', 'show']),
            new Middleware('permission:clientes.crear', only: ['store']),
            new Middleware('permission:clientes.editar', only: ['update']),
            new Middleware('permission:clientes.eliminar', only: ['destroy']),
        ];
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        return ClienteResource::collection(
            Cliente::with(['tipoDocumento', 'ciudad'])->buscar($request->input('buscar'))->orderBy('nombres')->paginate(15)
        );
    }

    public function store(ClienteRequest $request): JsonResponse
    {
        $cliente = Cliente::create($request->validated());

        return (new ClienteResource($cliente->load(['tipoDocumento', 'ciudad'])))->response()->setStatusCode(201);
    }

    public function show(Cliente $cliente): ClienteResource
    {
        return new ClienteResource($cliente->load(['tipoDocumento', 'ciudad']));
    }

    public function update(ClienteRequest $request, Cliente $cliente): ClienteResource
    {
        $cliente->update($request->validated());

        return new ClienteResource($cliente->load(['tipoDocumento', 'ciudad']));
    }

    public function destroy(Cliente $cliente): JsonResponse
    {
        $cliente->delete();

        return response()->json(['message' => 'Cliente eliminado.']);
    }
}
