{{-- Percorso guidato nella demo e collegamento alla pagina del settore.
     $intro: a chi serve; $steps: cosa provare, in ordine; $settore: slug in config/settori.php --}}
@props(['intro', 'steps', 'settore'])
@php($page = config('settori.' . $settore))
<div class="card shadow-sm mb-4">
    <div class="card-body p-4">
        <h2 class="h4 mb-3">
            <i class="fas fa-route text-primary me-2"></i>
            Come provare la demo in 5 minuti
        </h2>
        <p>{{ $intro }}</p>
        <ol class="mb-3">
            @foreach($steps as $step)
                <li class="mb-2">{{ $step }}</li>
            @endforeach
        </ol>
        <p class="mb-0 text-muted">
            Puoi modificare, aggiungere e cancellare quello che vuoi: la demo torna periodicamente ai dati di esempio,
            quindi non c'è niente che tu possa rompere.
        </p>
    </div>
</div>

<div class="card shadow-sm border-success mb-4">
    <div class="card-body p-4">
        <h2 class="h4 mb-3">
            <i class="fas fa-magic text-success me-2"></i>
            Dalla demo al tuo gestionale
        </h2>
        <p>
            La demo è un punto di partenza, non un prodotto da prendere così com'è. Raccontaci come lavori oggi
            (fogli Excel, moduli, passaggi tra colleghi) e in 48 ore ti prepariamo un prototipo gratuito con i tuoi
            dati di esempio. Se ti convince, lo sviluppiamo a prezzo fisso, con la data di consegna scritta nel contratto,
            e lo pubblichiamo nel cloud con backup e sicurezza gestiti da noi.
        </p>
        <div class="d-flex flex-column flex-sm-row gap-2">
            <a href="{{ route('home') }}#preventivo" class="btn btn-success">
                <i class="fas fa-rocket me-2"></i>Richiedi il prototipo gratuito
            </a>
            @if($page)
                <a href="{{ url($settore) }}" class="btn btn-outline-secondary">
                    <i class="fas {{ $page['icon'] }} me-2"></i>{{ $page['h1'] }}
                </a>
            @endif
        </div>
    </div>
</div>
