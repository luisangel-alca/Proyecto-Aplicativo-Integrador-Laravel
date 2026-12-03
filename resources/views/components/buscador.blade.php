@props(['placeholder' => 'Buscar...'])
<form method="GET" class="d-flex gap-2 flex-wrap">
    <div class="input-group" style="max-width: 360px">
        <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
        <input type="search" name="buscar" class="form-control" placeholder="{{ $placeholder }}" value="{{ request('buscar') }}">
    </div>
    {{ $slot }}
    <button class="btn btn-outline-primary">Buscar</button>
    @if (request()->query())
        <a href="{{ url()->current() }}" class="btn btn-light">Limpiar</a>
    @endif
</form>
