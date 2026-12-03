@props(['titulo', 'icono' => null, 'migas' => []])
<div class="page-header">
    <div>
        <h1>@if ($icono)<i class="bi {{ $icono }} text-primary me-2"></i>@endif{{ $titulo }}</h1>
        @if ($migas)
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
                    @foreach ($migas as $texto => $url)
                        @if ($url)
                            <li class="breadcrumb-item"><a href="{{ $url }}">{{ $texto }}</a></li>
                        @else
                            <li class="breadcrumb-item active">{{ $texto }}</li>
                        @endif
                    @endforeach
                </ol>
            </nav>
        @endif
    </div>
    <div class="d-flex gap-2 flex-wrap">{{ $slot }}</div>
</div>
