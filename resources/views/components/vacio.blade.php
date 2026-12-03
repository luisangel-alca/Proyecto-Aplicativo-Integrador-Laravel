@props(['mensaje' => 'No se encontraron registros.', 'colspan' => 10])
<tr><td colspan="{{ $colspan }}"><div class="empty-state"><i class="bi bi-inbox"></i>{{ $mensaje }}</div></td></tr>
