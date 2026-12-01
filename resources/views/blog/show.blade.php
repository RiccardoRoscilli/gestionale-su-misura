@extends('layouts.app')

@section('title', $articolo['title'])
@section('description', $articolo['description'])
@section('og_title', $articolo['titolo'])
@section('og_description', $articolo['description'])
@section('twitter_title', $articolo['titolo'])
@section('twitter_description', $articolo['description'])

@php
    $base = rtrim(config('app.url'), '/');
    $url = $base . '/blog/' . $articolo['slug'];
    $settore = $articolo['settore'] ? (config('settori')[$articolo['settore']] ?? null) : null;
    $schema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'BlogPosting',
                'headline' => $articolo['titolo'],
                'description' => $articolo['description'],
                'datePublished' => $articolo['data'],
                'mainEntityOfPage' => $url,
                'inLanguage' => 'it-IT',
                'author' => ['@type' => 'Organization', 'name' => 'Gestionale Su Misura', 'url' => $base . '/'],
                'publisher' => ['@type' => 'Organization', 'name' => 'Gestionale Su Misura', 'url' => $base . '/'],
            ],
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $base . '/'],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blog', 'item' => $base . '/blog'],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => $articolo['titolo'], 'item' => $url],
                ],
            ],
        ],
    ];
@endphp

@push('styles')
<style>
    .articolo { font-size: 1.08rem; line-height: 1.75; }
    .articolo h2 { font-size: 1.5rem; font-weight: 700; margin-top: 2.25rem; margin-bottom: 1rem; }
    .articolo h3 { font-size: 1.2rem; font-weight: 700; margin-top: 1.75rem; }
    .articolo table { width: 100%; margin-bottom: 1.5rem; }
    .articolo table th, .articolo table td { border: 1px solid #dee2e6; padding: .5rem .75rem; }
    .articolo blockquote { border-left: 4px solid #0d6efd; padding-left: 1rem; color: #555; }
</style>
@endpush

@section('content')
<article class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <nav aria-label="breadcrumb" class="mb-3">
                    <ol class="breadcrumb mb-0 small">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('blog.index') }}">Blog</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ $articolo['titolo'] }}</li>
                    </ol>
                </nav>
                <h1 class="display-6 fw-bold mb-3">{{ $articolo['titolo'] }}</h1>
                <p class="text-muted mb-4">
                    {{ \Carbon\Carbon::parse($articolo['data'])->locale('it')->isoFormat('D MMMM YYYY') }}
                    · {{ $articolo['minuti'] }} min di lettura
                </p>

                <div class="articolo">
                    {!! $articolo['html'] !!}
                </div>

                <div class="card border-0 bg-light mt-5">
                    <div class="card-body p-4 text-center">
                        <h2 class="h4 fw-bold mb-2">Vuoi vedere il tuo gestionale prima di decidere?</h2>
                        <p class="text-muted mb-3">
                            Raccontaci come lavori oggi: entro 48 ore ti mostriamo un prototipo funzionante, gratis e senza impegno.
                        </p>
                        <div class="d-flex flex-column flex-sm-row justify-content-center gap-2">
                            <a href="{{ route('home') }}#preventivo" class="btn btn-primary">
                                <i class="fas fa-rocket me-2"></i>Richiedi il prototipo gratuito
                            </a>
                            @if($settore)
                                <a href="{{ route('settori.' . $articolo['settore']) }}" class="btn btn-outline-primary">{{ $settore['h1'] }}</a>
                            @else
                                <a href="{{ route('software-gestionale') }}" class="btn btn-outline-primary">Software gestionale su misura</a>
                            @endif
                        </div>
                    </div>
                </div>

                <p class="mt-4"><a href="{{ route('blog.index') }}"><i class="fas fa-arrow-left me-1"></i>Tutti gli articoli</a></p>
            </div>
        </div>
    </div>
</article>

<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endsection
