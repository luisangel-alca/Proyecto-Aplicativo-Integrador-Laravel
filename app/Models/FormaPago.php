<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FormaPago extends Model
{
    protected $table = 'formas_pago';

    protected $fillable = ['descripcion'];

    public function facturas(): HasMany
    {
        return $this->hasMany(Factura::class);
    }
}
