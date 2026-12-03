<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ArticuloRequest;
use App\Http\Resources\ArticuloResource;
use App\Models\Articulo;
use App\Models\MovimientoInventario;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;

class ArticuloController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:articulos.ver', only: ['index', 'show']),
            new Middleware('permission:articulos.crear', only: ['store']),
            new Middleware('permission:articulos.editar', only: ['update']),
            new Middleware('permission:articulos.eliminar', only: ['destroy']),
        ];
    }

    /** GET /api/articulos?buscar=&stock_bajo=1 */
    public function index(Request $request): AnonymousResourceCollection
    {
        $articulos = Articulo::with(['tipoArticulo', 'proveedor'])
            ->buscar($request->input('buscar'))
            ->when($request->boolean('stock_bajo'), fn ($q) => $q->stockBajo())
            ->orderBy('descripcion')
            ->paginate($request->integer('por_pagina', 15));

        return ArticuloResource::collection($articulos);
    }

    public function store(ArticuloRequest $request): JsonResponse
    {
        $articulo = DB::transaction(function () use ($request) {
            $articulo = Articulo::create($request->safe()->except('imagen'));
            MovimientoInventario::create([
                'articulo_id' => $articulo->id, 'user_id' => $request->user()->id, 'tipo' => 'entrada',
                'cantidad' => $articulo->stock, 'stock_anterior' => 0, 'stock_nuevo' => $articulo->stock,
                'motivo' => 'Stock inicial (API)',
            ]);

            return $articulo;
        });

        return (new ArticuloResource($articulo->load(['tipoArticulo', 'proveedor'])))
            ->response()->setStatusCode(201);
    }

    public function show(Articulo $articulo): ArticuloResource
    {
        return new ArticuloResource($articulo->load(['tipoArticulo', 'proveedor']));
    }

    public function update(ArticuloRequest $request, Articulo $articulo): ArticuloResource
    {
        $articulo->update($request->safe()->except('imagen'));

        return new ArticuloResource($articulo->load(['tipoArticulo', 'proveedor']));
    }

    public function destroy(Articulo $articulo): JsonResponse
    {
        $articulo->delete();

        return response()->json(['message' => 'Artículo eliminado.']);
    }
}
