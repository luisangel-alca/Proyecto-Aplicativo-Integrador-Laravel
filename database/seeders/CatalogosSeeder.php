<?php

namespace Database\Seeders;

use App\Models\Ciudad;
use App\Models\FormaPago;
use App\Models\TipoArticulo;
use App\Models\TipoDocumento;
use Illuminate\Database\Seeder;

class CatalogosSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['DNI', 'Documento Nacional de Identidad', 8],
            ['RUC', 'Registro Único de Contribuyentes', 11],
            ['CE', 'Carné de Extranjería', 12],
            ['PAS', 'Pasaporte', 12],
        ] as [$abrev, $desc, $long]) {
            TipoDocumento::firstOrCreate(['abreviatura' => $abrev], ['descripcion' => $desc, 'longitud' => $long]);
        }

        foreach (['Arequipa', 'Lima', 'Cusco', 'Puno', 'Tacna', 'Moquegua', 'Juliaca', 'Camaná', 'Mollendo', 'Ica'] as $ciudad) {
            Ciudad::firstOrCreate(['nombre' => $ciudad]);
        }

        foreach (['Abarrotes', 'Bebidas', 'Limpieza', 'Cuidado personal', 'Lácteos', 'Snacks y golosinas', 'Útiles de oficina'] as $tipo) {
            TipoArticulo::firstOrCreate(['descripcion' => $tipo]);
        }

        foreach (['Efectivo', 'Tarjeta de débito', 'Tarjeta de crédito', 'Yape / Plin', 'Transferencia bancaria'] as $forma) {
            FormaPago::firstOrCreate(['descripcion' => $forma]);
        }
    }
}
