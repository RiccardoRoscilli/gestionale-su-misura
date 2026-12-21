@extends('layouts.app')

@section('title', $page['title'])
@section('description', $page['description'])

@section('content')
@php($isFree = $page['free'] ?? false)
@php($isMenu = ($page['gruppo'] ?? null) === 'menu')
@php($slug = request()->path())
@php($provaUrl = 'https://menu-demo.gestionale-su-misura.com/prova-gratis?utm_source=gestionale-su-misura&utm_medium=referral&utm_campaign=' . $slug)
<!-- Intestazione -->
<section class="py-5 bg-light border-bottom">
    <div class="container py-lg-4">
        <div class="row justify-content-center text-center">
            <div class="col-lg-9">
                <nav aria-label="breadcrumb" class="d-flex justify-content-center mb-3">
                    <ol class="breadcrumb mb-0 small">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ $page['h1'] }}</li>
                    </ol>
                </nav>
                <i class="fas {{ $page['icon'] }} fa-3x text-{{ $page['color'] }} mb-3"></i>
                <h1 class="display-5 fw-bold mb-3">{{ $page['h1'] }}</h1>
                <p class="lead text-muted mb-4">{{ $page['lead'] }}</p>
                <div class="d-flex flex-column flex-sm-row justify-content-center gap-3">
                    @if($isMenu)
                        <a href="{{ $provaUrl }}" class="btn btn-{{ $page['color'] }} btn-lg">
                            <i class="fas fa-camera me-2"></i>Carica il tuo menu, è gratis
                        </a>
                    @endif
                    @if(isset($page['external']))
                        <a href="{{ $page['external']['url'] }}" target="_blank" rel="noopener" class="btn btn-{{ $page['color'] }} btn-lg">
                            <i class="fas fa-external-link-alt me-2"></i>{{ $page['external']['label'] }}
                        </a>
                    @endif
                    @if(isset($page['demo']))
                        <a href="{{ route($page['demo']['route']) }}" class="btn btn-{{ $page['color'] }} btn-lg">
                            <i class="fas fa-play me-2"></i>{{ $page['demo']['label'] }}
                        </a>
                    @endif
                    <a href="{{ route('home') }}#preventivo" class="btn btn-outline-secondary btn-lg">
                        <i class="fas fa-rocket me-2"></i>{{ $isFree ? 'Ti serve qualcosa su misura?' : 'Richiedi un preventivo' }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Problemi -->
<section class="py-5">
    <div class="container">
        <h2 class="h3 fw-bold text-center mb-4">Ti riconosci in una di queste situazioni?</h2>
        <div class="row justify-content-center">
            @foreach($page['problems'] as $problem)
                <div class="col-md-4 mb-3">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <i class="fas fa-exclamation-circle text-danger me-2"></i>{{ $problem }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Funzioni -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="h3 fw-bold text-center mb-2">Cosa fa</h2>
        <p class="text-center text-muted mb-5">
            {{ $page['features_intro'] ?? ($isMenu ? 'Tutto quello che serve al tuo locale, dal menu agli ordini.' : ($isFree ? 'Tutto quello che serve per gestire la coda dal telefono.' : 'Le funzioni che trovi già nella demo, pronte da adattare al tuo modo di lavorare.')) }}
        </p>
        <div class="row">
            @foreach($page['features'] as [$icon, $name, $text])
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="d-flex">
                        <i class="fas {{ $icon }} fa-2x text-{{ $page['color'] }} me-3 mt-1" style="width: 40px;"></i>
                        <div>
                            <h3 class="h6 fw-bold mb-1">{{ $name }}</h3>
                            <p class="text-muted mb-0">{{ $text }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

@foreach($page['sections'] ?? [] as $section)
<!-- Approfondimento: {{ $section['title'] }} -->
<section class="py-5 {{ $loop->odd ? '' : 'bg-light' }}">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <h2 class="h3 fw-bold mb-3">
                    @isset($section['icon'])<i class="fas {{ $section['icon'] }} text-{{ $page['color'] }} me-2"></i>@endisset{{ $section['title'] }}
                </h2>
                @foreach((array) $section['text'] as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
                @if(!empty($section['points']))
                    <ul class="list-unstyled mb-0">
                        @foreach($section['points'] as $point)
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>{{ $point }}</li>
                        @endforeach
                    </ul>
                @endif
                @if(!empty($section['custom']))
                    <p class="text-muted small mt-3 mb-0"><i class="fas fa-magic me-1"></i>Su misura: {{ $section['custom'] }}</p>
                @endif
            </div>
        </div>
    </div>
</section>
@endforeach

<!-- Su misura -->
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="card border-{{ $page['color'] }} shadow-sm">
                    <div class="card-body p-4">
                        <h2 class="h4 fw-bold mb-3">
                            <i class="fas fa-magic text-{{ $page['color'] }} me-2"></i>{{ $isFree ? 'Gratis, e se serve di più' : 'Su misura per la tua azienda' }}
                        </h2>
                        <p class="mb-3">{{ $page['custom'] }}</p>
                        @unless($isFree)
                            <ul class="list-unstyled mb-0">
                                <li class="mb-2"><i class="fas fa-bolt text-warning me-2"></i><strong>Prototipo gratuito in 48 ore</strong> con i tuoi dati di esempio</li>
                                <li class="mb-2"><i class="fas fa-calendar-check text-primary me-2"></i><strong>Prezzo fisso e data di consegna</strong> scritti nel contratto</li>
                                <li class="mb-0"><i class="fas fa-cloud text-info me-2"></i><strong>Nel cloud</strong> con backup giornalieri, sicurezza e aggiornamenti gestiti da noi</li>
                            </ul>
                        @endunless
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@if($isMenu)
<!-- Menu digitale per altri locali -->
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9 text-center">
                <h2 class="h4 fw-bold mb-3">Menu digitale per ogni locale</h2>
                <div class="d-flex flex-wrap justify-content-center gap-2">
                    @foreach(require base_path('config/settori.php') as $altroSlug => $altra)
                        @if(($altra['gruppo'] ?? null) === 'menu' && $altroSlug !== $slug)
                            <a href="{{ url($altroSlug) }}" class="btn btn-outline-{{ $page['color'] }} btn-sm">{{ $altra['h1'] }}</a>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endif

<!-- Domande frequenti -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <h2 class="h3 fw-bold text-center mb-4">Domande frequenti</h2>
                <div class="accordion" id="faq">
                    @foreach($page['faqs'] as $i => [$question, $answer])
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button {{ $i ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#faq-{{ $i }}" aria-expanded="{{ $i ? 'false' : 'true' }}">
                                    {{ $question }}
                                </button>
                            </h3>
                            <div id="faq-{{ $i }}" class="accordion-collapse collapse {{ $i ? '' : 'show' }}" data-bs-parent="#faq">
                                <div class="accordion-body">{{ $answer }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Chiamata all'azione -->
<section class="py-5 text-center">
    <div class="container">
        @if($isMenu)
        <h2 class="h3 fw-bold mb-3">Prova Menu QR con il tuo menu</h2>
        <p class="text-muted mb-4">Carica la foto o il PDF del menu: in pochi minuti è online, gratis per sempre.</p>
        <a href="{{ $provaUrl }}" class="btn btn-warning btn-lg mb-4">
            <i class="fas fa-camera me-2"></i>Carica il tuo menu
        </a>
        <p class="small text-muted mb-0">Ti serve un gestionale per il resto della tua attività? <a href="{{ route('home') }}#preventivo">Raccontaci come lavori</a>.</p>
        @else
        <h2 class="h3 fw-bold mb-3">{{ $isFree ? 'Ti serve un gestionale per il resto della tua attività?' : 'Vuoi un gestionale così, fatto sui tuoi processi?' }}</h2>
        <p class="text-muted mb-4">Raccontaci come lavori: entro 48 ore ricevi un prototipo gratuito.</p>
        <a href="{{ route('home') }}#preventivo" class="btn btn-primary btn-lg">
            <i class="fas fa-rocket me-2"></i>Richiedi il prototipo gratuito
        </a>
        @endif
    </div>
</section>

<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => array_map(fn ($faq) => [
        '@type' => 'Question',
        'name' => $faq[0],
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq[1]],
    ], $page['faqs']),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
@endsection
