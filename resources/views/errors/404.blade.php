@extends('layouts.app')

@section('title', 'Pagina non trovata | Gestionale Su Misura')
@section('description', 'La pagina che cerchi non esiste o è stata spostata.')
@section('robots', 'noindex, follow')

@section('content')
<section class="py-5">
    <div class="container py-lg-4">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <i class="fas fa-map-signs fa-3x text-primary mb-3"></i>
                <h1 class="display-5 fw-bold mb-3">Pagina non trovata</h1>
                <p class="lead text-muted mb-4">
                    La pagina che cerchi non esiste o è stata spostata. Da qui puoi tornare alla home,
                    guardare le soluzioni per il tuo settore o chiederci un prototipo gratuito.
                </p>
                <div class="d-flex flex-column flex-sm-row justify-content-center gap-3 mb-5">
                    <a href="{{ route('home') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-home me-2"></i>Torna alla home
                    </a>
                    <a href="{{ route('home') }}#preventivo" class="btn btn-outline-secondary btn-lg">
                        <i class="fas fa-rocket me-2"></i>Richiedi il prototipo gratuito
                    </a>
                </div>

                <h2 class="h5 fw-bold mb-3">Soluzioni per settore</h2>
                <div class="d-flex flex-wrap justify-content-center gap-2">
                    @foreach(config('settori', []) as $slug => $settore)
                        <a href="{{ url($slug) }}" class="btn btn-light border">
                            <i class="fas {{ $settore['icon'] }} text-{{ $settore['color'] }} me-1"></i>{{ $settore['h1'] }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
