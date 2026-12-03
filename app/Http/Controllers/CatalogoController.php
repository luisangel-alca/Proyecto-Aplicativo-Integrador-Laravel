<?php

namespace App\Http\Controllers;

use App\Models\Ciudad;
use App\Models\FormaPago;
use App\Models\TipoArticulo;
use App\Models\TipoDocumento;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Mantenimiento de tablas maestras pequeñas: tipos de documento, ciudades,
 * tipos de artículo y formas de pago. Un solo controlador evita repetir código.
 */
class CatalogoController extends Controller
{
    private const CATALOGOS = [
        'tipos-documento' => [
            'modelo' => TipoDocumento::class, 'titulo' => 'Tipos de documento', 'icono' => 'bi-person-vcard',
            'campos' => ['abreviatura' => 'Abreviatura', 'descripcion' => 'Descripción', 'longitud' => 'N.º de dígitos'],
            'relacion' => 'clientes',
        ],
        'ciudades' => [
            'modelo' => Ciudad::class, 'titulo' => 'Ciudades', 'icono' => 'bi-geo-alt',
            'campos' => ['nombre' => 'Nombre'], 'relacion' => 'clientes',
        ],
        'tipos-articulo' => [
            'modelo' => TipoArticulo::class, 'titulo' => 'Tipos de artículo', 'icono' => 'bi-tags',
            'campos' => ['descripcion' => 'Descripción'], 'relacion' => 'articulos',
        ],
        'formas-pago' => [
            'modelo' => FormaPago::class, 'titulo' => 'Formas de pago', 'icono' => 'bi-credit-card',
            'campos' => ['descripcion' => 'Descripción'], 'relacion' => 'facturas',
        ],
    ];

    public function index(string $catalogo, Request $request): View
    {
        $config = $this->config($catalogo);
        $modelo = $config['modelo'];

        $editar = $request->filled('editar') ? $modelo::findOrFail($request->input('editar')) : null;

        return view('catalogos.index', [
            'catalogo' => $catalogo,
            'config' => $config,
            'registros' => $modelo::withCount($config['relacion'])->orderBy(array_key_first($config['campos']))->get(),
            'editar' => $editar,
            'catalogos' => self::CATALOGOS,
        ]);
    }

    public function store(string $catalogo, Request $request): RedirectResponse
    {
        $config = $this->config($catalogo);
        $config['modelo']::create($request->validate($this->reglas($config)));

        return redirect()->route('catalogos.index', $catalogo)->with('success', 'Registro agregado correctamente.');
    }

    public function update(string $catalogo, int $id, Request $request): RedirectResponse
    {
        $config = $this->config($catalogo);
        $registro = $config['modelo']::findOrFail($id);
        $registro->update($request->validate($this->reglas($config, $id)));

        return redirect()->route('catalogos.index', $catalogo)->with('success', 'Registro actualizado correctamente.');
    }

    public function destroy(string $catalogo, int $id): RedirectResponse
    {
        $config = $this->config($catalogo);
        $registro = $config['modelo']::findOrFail($id);

        try {
            $registro->delete();
        } catch (QueryException) {
            return back()->with('error', 'No se puede eliminar porque tiene registros relacionados.');
        }

        return redirect()->route('catalogos.index', $catalogo)->with('success', 'Registro eliminado correctamente.');
    }

    private function config(string $catalogo): array
    {
        abort_unless(isset(self::CATALOGOS[$catalogo]), 404);

        return self::CATALOGOS[$catalogo];
    }

    private function reglas(array $config, ?int $id = null): array
    {
        $tabla = (new $config['modelo'])->getTable();
        $reglas = [];
        foreach ($config['campos'] as $campo => $etiqueta) {
            $reglas[$campo] = $campo === 'longitud'
                ? ['nullable', 'integer', 'between:1,20']
                : ['required', 'string', 'max:60', Rule::unique($tabla, $campo)->ignore($id)];
        }

        return $reglas;
    }
}
