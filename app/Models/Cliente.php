<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cliente extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'clientes';

    protected $fillable = [
        'tipo_documento_id', 'numero_documento', 'nombres', 'apellidos',
        'direccion', 'ciudad_id', 'telefono', 'email',
    ];

    public function tipoDocumento(): BelongsTo
    {
        return $this->belongsTo(TipoDocumento::class);
    }

    public function ciudad(): BelongsTo
    {
        return $this->belongsTo(Ciudad::class);
    }

    public function facturas(): HasMany
    {
        return $this->hasMany(Factura::class);
    }

    /** Nombre completo o razón social. */
    public function getNombreCompletoAttribute(): string
    {
        return trim($this->nombres.' '.$this->apellidos);
    }

    /** Búsqueda por documento, nombres o apellidos. */
    public function scopeBuscar(Builder $query, ?string $texto): Builder
    {
        if (! $texto) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($texto) {
            $q->where('numero_documento', 'like', "%{$texto}%")
                ->orWhere('nombres', 'like', "%{$texto}%")
                ->orWhere('apellidos', 'like', "%{$texto}%");
        });
    }
}
