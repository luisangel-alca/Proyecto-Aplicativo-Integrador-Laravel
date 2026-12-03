<?php

namespace App\Exports;

use App\Models\Cliente;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ClientesExport implements FromQuery, ShouldAutoSize, WithHeadings, WithMapping, WithStyles
{
    public function query()
    {
        return Cliente::with(['tipoDocumento', 'ciudad'])->orderBy('nombres');
    }

    public function headings(): array
    {
        return ['Tipo doc.', 'N.º documento', 'Nombres / Razón social', 'Apellidos', 'Dirección', 'Ciudad', 'Teléfono', 'Correo', 'Registrado'];
    }

    public function map($cliente): array
    {
        return [
            $cliente->tipoDocumento->abreviatura,
            $cliente->numero_documento,
            $cliente->nombres,
            $cliente->apellidos,
            $cliente->direccion,
            $cliente->ciudad->nombre,
            $cliente->telefono,
            $cliente->email,
            $cliente->created_at?->format('d/m/Y'),
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [1 => ['font' => ['bold' => true]]];
    }
}
