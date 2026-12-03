<?php

namespace App\Policies;

use App\Models\Factura;
use App\Models\User;

class FacturaPolicy
{
    /** El administrador ve todas las facturas; el vendedor solo las suyas. */
    public function view(User $user, Factura $factura): bool
    {
        return $user->can('facturas.ver-todas') || $factura->user_id === $user->id;
    }

    /** Solo se registran devoluciones sobre facturas emitidas propias (o cualquiera si es administrador). */
    public function devolver(User $user, Factura $factura): bool
    {
        return $user->can('devoluciones.crear')
            && ! $factura->anulada
            && $this->view($user, $factura);
    }
}
