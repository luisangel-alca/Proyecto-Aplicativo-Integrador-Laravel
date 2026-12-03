@props(['action', 'mensaje' => '¿Está seguro de eliminar este registro?', 'titulo' => 'Eliminar'])
<form action="{{ $action }}" method="POST" class="d-inline" data-confirm="{{ $mensaje }}">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-sm btn-outline-danger btn-icon" title="{{ $titulo }}"><i class="bi bi-trash"></i></button>
</form>
