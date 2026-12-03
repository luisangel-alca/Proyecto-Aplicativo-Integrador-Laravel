<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class VentasExport implements FromCollection, ShouldAutoSize, WithColumnFormatting, WithHeadings, WithStyles, WithTitle
{
    public function __construct(private Collection $facturas, private array $resumen) {}

    public function collection(): Collection
    {
        $filas = $this->facturas->map(fn ($f) => [
            $f->numero,
            $f->fecha_facturacion->format('d/m/Y H:i'),
            $f->cliente->nombre_completo,
            $f->empleado->name,
            $f->formaPago->descripcion,
            (float) $f->subtotal,
            (float) $f->igv,
            (float) $f->total,
        ]);

        // Fila de totales
        return $filas->push(['', '', '', '', 'TOTALES', (float) $this->resumen['subtotal'], (float) $this->resumen['igv'], (float) $this->resumen['total']]);
    }

    public function headings(): array
    {
        return ['N.º factura', 'Fecha', 'Cliente', 'Vendedor', 'Forma de pago', 'Subtotal', 'IGV', 'Total'];
    }

    public function columnFormats(): array
    {
        return ['F' => '#,##0.00', 'G' => '#,##0.00', 'H' => '#,##0.00'];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
            $this->facturas->count() + 2 => ['font' => ['bold' => true]],
        ];
    }

    public function title(): string
    {
        return 'Ventas';
    }
}
