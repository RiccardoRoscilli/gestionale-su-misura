@extends('layouts.app')

@section('title', 'Blog: guide su gestionali e processi | Gestionale Su Misura')
@section('description', 'Guide pratiche per PMI: quando lasciare Excel, come scegliere un gestionale, come organizzare clienti, interventi, ordini e scadenze.')

@section('content')
<section class="py-5 bg-light border-bottom">
    <div class="container py-lg-3">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <nav aria-label="breadcrumb" class="d-flex justify-content-center mb-3">
                    <ol class="breadcrumb mb-0 small">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Blog</li>
                    </ol>
                </nav>
                <h1 class="display-6 fw-bold mb-3">Guide per organizzare il lavoro della tua azienda</h1>
                <p class="lead text-muted mb-0">
                    Articoli pratici su gestionali, Excel e processi aziendali, scritti per chi manda avanti una piccola o media impresa.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            @forelse($articoli as $articolo)
                <div class="col-md-6 col-lg-4">
                    <article class="card h-100 shadow-sm border-0">
                        <div class="card-body d-flex flex-column">
                            <p class="small text-muted mb-2">
                                {{ \Carbon\Carbon::parse($articolo['data'])->locale('it')->isoFormat('D MMMM YYYY') }}
                                · {{ $articolo['minuti'] }} min di lettura
                            </p>
                            <h2 class="h5 fw-bold">
                                <a href="{{ route('blog.show', $articolo['slug']) }}" class="text-decoration-none stretched-link">{{ $articolo['titolo'] }}</a>
                            </h2>
                            <p class="text-muted mb-0">{{ $articolo['description'] }}</p>
                        </div>
                    </article>
                </div>
            @empty
                <p class="text-muted text-center">Presto i primi articoli.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection
