<?php

return [
    // Tasa del Impuesto General a las Ventas (Perú)
    'igv' => (float) env('FACTURACION_IGV', 0.18),

    // Serie de los comprobantes internos
    'serie' => env('FACTURACION_SERIE', 'F001'),

    // Datos de la empresa que aparecen en la factura PDF
    'empresa' => [
        'razon_social' => env('EMPRESA_RAZON_SOCIAL', 'Distribuidora Pedro P. Díaz S.A.C.'),
        'ruc' => env('EMPRESA_RUC', '20123456789'),
        'direccion' => env('EMPRESA_DIRECCION', 'Av. Independencia 1250, Arequipa'),
        'telefono' => env('EMPRESA_TELEFONO', '054-123456'),
    ],
];
