<?php

namespace App\Exports;

use App\Models\Proveedor;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ProveedoresExport implements FromQuery, ShouldAutoSize, WithHeadings, WithMapping, WithStyles
{
    public function query()
    {
        return Proveedor::with(['tipoDocumento', 'ciudad'])->withCount('articulos')->orderBy('nombre_comercial');
    }

    public function headings(): array
    {
        return ['Tipo doc.', 'N.º documento', 'Razón social', 'Nombre comercial', 'Dirección', 'Ciudad', 'Teléfono', 'Correo', 'N.º artículos'];
    }

    public function map($p): array
    {
        return [
            $p->tipoDocumento->abreviatura, $p->numero_documento, trim($p->nombres.' '.$p->apellidos),
            $p->nombre_comercial, $p->direccion, $p->ciudad->nombre, $p->telefono, $p->email, $p->articulos_count,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [1 => ['font' => ['bold' => true]]];
    }
}
