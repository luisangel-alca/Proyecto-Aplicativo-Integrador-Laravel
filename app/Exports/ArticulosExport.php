<?php

namespace App\Exports;

use App\Models\Articulo;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ArticulosExport implements FromQuery, ShouldAutoSize, WithColumnFormatting, WithHeadings, WithMapping, WithStyles
{
    public function query()
    {
        return Articulo::with(['tipoArticulo', 'proveedor'])->orderBy('descripcion');
    }

    public function headings(): array
    {
        return ['Código', 'Descripción', 'Tipo', 'Proveedor', 'Precio costo', 'Precio venta', 'Stock', 'Stock mínimo', 'Fecha ingreso'];
    }

    public function map($a): array
    {
        return [
            $a->codigo, $a->descripcion, $a->tipoArticulo->descripcion, $a->proveedor->nombre_comercial,
            (float) $a->precio_costo, (float) $a->precio_venta, $a->stock, $a->stock_minimo, $a->fecha_ingreso->format('d/m/Y'),
        ];
    }

    public function columnFormats(): array
    {
        return ['E' => '#,##0.00', 'F' => '#,##0.00'];
    }

    public function styles(Worksheet $sheet): array
    {
        return [1 => ['font' => ['bold' => true]]];
    }
}
