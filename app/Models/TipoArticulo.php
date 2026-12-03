<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TipoArticulo extends Model
{
    protected $table = 'tipos_articulo';

    protected $fillable = ['descripcion'];

    public function articulos(): HasMany
    {
        return $this->hasMany(Articulo::class);
    }
}
