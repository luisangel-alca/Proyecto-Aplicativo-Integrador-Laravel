<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class InventarioExport implements FromCollection, ShouldAutoSize, WithColumnFormatting, WithHeadings, WithStyles
{
    public function __construct(private Collection $articulos) {}

    public function collection(): Collection
    {
        return $this->articulos->map(fn ($a) => [
            $a->codigo,
            $a->descripcion,
            $a->tipoArticulo->descripcion,
            $a->stock,
            $a->stock_minimo,
            (float) $a->precio_costo,
            (float) $a->precio_venta,
            round($a->stock * $a->precio_costo, 2),
            round($a->stock * $a->precio_venta, 2),
            $a->stock_bajo ? 'STOCK BAJO' : 'OK',
        ]);
    }

    public function headings(): array
    {
        return ['Código', 'Descripción', 'Tipo', 'Stock', 'Stock mín.', 'Costo unit.', 'Precio venta', 'Valor costo', 'Valor venta', 'Estado'];
    }

    public function columnFormats(): array
    {
        return ['F' => '#,##0.00', 'G' => '#,##0.00', 'H' => '#,##0.00', 'I' => '#,##0.00'];
    }

    public function styles(Worksheet $sheet): array
    {
        return [1 => ['font' => ['bold' => true]]];
    }
}
