@extends('layouts.app')

@section('title', 'Software Gestionale per PMI su Misura | Gestionale Su Misura')
@section('description', 'Software gestionale per PMI fatto sui tuoi processi: prototipo gratis in 48 ore, prezzo fisso da €2.900, nel cloud. Confronta pacchetto e su misura.')

@php
    $faqs = [
        ['Cos\'è un software gestionale?', 'È il programma con cui un\'azienda tiene in ordine il proprio lavoro quotidiano: clienti e fornitori, preventivi e ordini, magazzino, interventi, scadenze, documenti e report. Al posto di fogli Excel sparsi, i dati stanno in un unico posto e ognuno vede quello che gli serve.'],
        ['Meglio un gestionale pronto o su misura?', 'Un gestionale pronto conviene se il tuo modo di lavorare è standard e ti adatti alle sue schermate. Un gestionale su misura conviene quando i tuoi processi sono particolari, quando oggi usi Excel perché i pacchetti non ti bastano o quando paghi licenze per funzioni che non usi.'],
        ['Quanto costa un software gestionale su misura?', 'Lo sviluppo è a prezzo fisso: da €2.900 per un gestionale con fino a 3 moduli (consegna in 2 settimane), €5.900 fino a 8 moduli con integrazioni (4 settimane), da €9.900 per un ERP completo (6–8 settimane). L\'hosting nel cloud è un canone mensile separato.'],
        ['Quanto tempo serve?', 'Il prototipo funzionante arriva entro 48 ore dalla prima chiacchierata, gratis. Il gestionale completo richiede da 2 a 8 settimane, con la data di consegna scritta nel contratto.'],
        ['Posso usarlo dal telefono?', 'Sì. Il gestionale funziona nel browser di computer, tablet e smartphone, senza installare nulla.'],
        ['Posso portare i dati che ho già su Excel?', 'Sì, l\'importazione dei dati da Excel è inclusa in tutti i pacchetti.'],
        ['Di chi sono il software e i dati?', 'Il software resta nostro: paghi lo sviluppo una volta e poi il canone mensile di hosting, che copre cloud, backup, sicurezza e aggiornamenti. Non paghi licenze per utente o per postazione. I dati invece sono tuoi: se un giorno smetti, ti consegniamo una copia completa in Excel o CSV.'],
    ];
    $settori = config('settori', []);
@endphp

@section('content')
<!-- Intestazione -->
<section class="py-5 bg-light border-bottom">
    <div class="container py-lg-4">
        <div class="row justify-content-center text-center">
            <div class="col-lg-9">
                <nav aria-label="breadcrumb" class="d-flex justify-content-center mb-3">
                    <ol class="breadcrumb mb-0 small">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Software gestionale</li>
                    </ol>
                </nav>
                <i class="fas fa-cogs fa-3x text-primary mb-3"></i>
                <h1 class="display-5 fw-bold mb-3">Software gestionale per PMI, fatto sui tuoi processi</h1>
                <p class="lead text-muted mb-4">
                    Non un pacchetto da adattare, ma un gestionale costruito su come lavori tu: clienti, ordini, magazzino,
                    interventi e documenti in un unico posto. Prototipo gratuito in 48 ore e prezzo fisso scritto nel contratto.
                </p>
                <div class="d-flex flex-column flex-sm-row justify-content-center gap-3">
                    <a href="{{ route('home') }}#preventivo" class="btn btn-primary btn-lg">
                        <i class="fas fa-rocket me-2"></i>Richiedi il prototipo gratuito
                    </a>
                    <a href="#esempi" class="btn btn-outline-secondary btn-lg">
                        <i class="fas fa-play me-2"></i>Guarda gli esempi
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Cos'è -->
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <h2 class="h3 fw-bold mb-3">Cos'è un software gestionale e quando serve</h2>
                <p>
                    Un software gestionale è il programma con cui un'azienda organizza il lavoro di ogni giorno:
                    anagrafiche di clienti e fornitori, preventivi, ordini, magazzino, interventi, scadenze e report.
                    Serve quando i fogli Excel, le chat e le agende di carta non bastano più: i dati sono sparsi,
                    nessuno sa qual è la versione giusta e preparare un riepilogo richiede ore.
                </p>
                <p class="mb-0">
                    I segnali sono sempre gli stessi: informazioni copiate a mano da un file all'altro, errori nei documenti,
                    domande continue tra colleghi su "a che punto è" un lavoro, e la sensazione di non avere i numeri
                    dell'azienda sotto controllo.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Pacchetto o su misura -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <h2 class="h3 fw-bold text-center mb-2">Gestionale pronto o su misura?</h2>
                <p class="text-center text-muted mb-4">Le due strade, a confronto senza giri di parole.</p>
                <div class="table-responsive">
                    <table class="table table-bordered bg-white align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col"></th>
                                <th scope="col">Gestionale pronto (pacchetto)</th>
                                <th scope="col" class="text-primary">Gestionale su misura</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <th scope="row">Processi</th>
                                <td>Ti adatti tu alle schermate del programma</td>
                                <td>Il programma segue il tuo modo di lavorare</td>
                            </tr>
                            <tr>
                                <th scope="row">Funzioni</th>
                                <td>Tante, molte delle quali non usi</td>
                                <td>Solo quelle che ti servono, più semplici da imparare</td>
                            </tr>
                            <tr>
                                <th scope="row">Costi</th>
                                <td>Licenza o abbonamento per utente, per sempre</td>
                                <td>Sviluppo a prezzo fisso, poi solo l'hosting mensile</td>
                            </tr>
                            <tr>
                                <th scope="row">Integrazioni</th>
                                <td>Quelle previste dal produttore</td>
                                <td>Con i tuoi sistemi: fatturazione elettronica, e-commerce, corrieri</td>
                            </tr>
                            <tr>
                                <th scope="row">Quando conviene</th>
                                <td>Attività con processi standard</td>
                                <td>Processi particolari, oggi gestiti su Excel perché i pacchetti non bastano</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Cosa può gestire -->
<section class="py-5">
    <div class="container">
        <h2 class="h3 fw-bold text-center mb-2">Cosa può gestire il tuo gestionale</h2>
        <p class="text-center text-muted mb-5">Scegli i moduli che ti servono: li costruiamo e li colleghiamo tra loro.</p>
        <div class="row">
            @foreach([
                ['fa-address-book', 'Clienti e fornitori', 'Anagrafiche complete, contatti, sedi, note e storico di tutto quello che è successo.'],
                ['fa-file-invoice', 'Preventivi e ordini', 'Preventivi con stati, ordini e documenti in PDF generati in automatico.'],
                ['fa-boxes', 'Magazzino', 'Giacenze, movimenti, DDT e, per chi produce, distinte base e terzisti.'],
                ['fa-calendar-alt', 'Interventi e attività', 'Pianificazione, assegnazione al personale, ore lavorate e avanzamento.'],
                ['fa-plug', 'Integrazioni', 'Fatturazione elettronica, e-commerce, corrieri e gli altri sistemi che usi già.'],
                ['fa-chart-bar', 'Dashboard e report', 'I numeri dell\'azienda aggiornati, senza ricostruirli a mano ogni mese.'],
            ] as [$icon, $name, $text])
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="d-flex">
                        <i class="fas {{ $icon }} fa-2x text-primary me-3 mt-1" style="width: 40px;"></i>
                        <div>
                            <h3 class="h6 fw-bold mb-1">{{ $name }}</h3>
                            <p class="text-muted mb-0">{{ $text }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <p class="text-center text-muted mb-0">
            Ogni gestionale ha utenti con ruoli e permessi, funziona dal telefono e importa i dati che hai già su Excel.
        </p>
    </div>
</section>

<!-- Esempi -->
<section class="py-5 bg-light" id="esempi">
    <div class="container">
        <h2 class="h3 fw-bold text-center mb-2">Esempi di gestionali che abbiamo realizzato</h2>
        <p class="text-center text-muted mb-5">Per quasi tutti c'è una demo che puoi provare gratis, con dati di esempio.</p>
        <div class="row">
            @foreach($settori as $slug => $settore)
                <div class="col-md-6 col-lg-4 mb-4">
                    <a href="{{ url($slug) }}" class="card h-100 border-0 shadow-sm text-decoration-none text-body">
                        <div class="card-body">
                            <i class="fas {{ $settore['icon'] }} fa-2x text-{{ $settore['color'] }} mb-3"></i>
                            <h3 class="h6 fw-bold">{{ $settore['h1'] }}</h3>
                            <p class="text-muted small mb-0">{{ $settore['lead'] }}</p>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Quanto costa -->
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <h2 class="h3 fw-bold mb-3">Quanto costa un software gestionale su misura</h2>
                <p>
                    Prezzo fisso, deciso prima di iniziare e scritto nel contratto insieme alla data di consegna.
                    Se consegniamo in ritardo, per ogni settimana di ritardo hai un mese di hosting gratis.
                </p>
                <ul class="list-unstyled mb-3">
                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i><strong>Start, €2.900</strong>: fino a 3 moduli, consegna in 2 settimane</li>
                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i><strong>Business, €5.900</strong>: fino a 8 moduli e integrazioni, consegna in 4 settimane</li>
                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i><strong>ERP, da €9.900</strong>: magazzino, produzione, multi-sede, consegna in 6–8 settimane</li>
                </ul>
                <p class="mb-0">
                    L'hosting nel cloud è un canone mensile separato, con backup giornalieri, sicurezza e aggiornamenti gestiti da noi.
                    <a href="{{ route('home') }}#prezzi">Vedi tutti i dettagli dei prezzi</a>.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Come lavoriamo -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <h2 class="h3 fw-bold mb-4">Come lavoriamo, dal primo contatto alla consegna</h2>
                <ol class="mb-0">
                    <li class="mb-3"><strong>Ci racconti come lavori.</strong> Una chiamata o due righe nel modulo: cosa gestisci oggi, con quali file, chi fa cosa.</li>
                    <li class="mb-3"><strong>Prototipo gratuito in 48 ore.</strong> Un gestionale funzionante con i tuoi dati di esempio, da provare con i colleghi. Se non ti convince, non paghi nulla.</li>
                    <li class="mb-3"><strong>Prezzo fisso e data di consegna.</strong> Definiamo insieme i moduli e mettiamo prezzo e data nel contratto.</li>
                    <li class="mb-0"><strong>Sviluppo e consegna.</strong> Vedi i progressi ogni settimana, importiamo i tuoi dati, formiamo il personale e pubblichiamo il gestionale nel cloud.</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<!-- Domande frequenti -->
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <h2 class="h3 fw-bold text-center mb-4">Domande frequenti sul software gestionale</h2>
                <div class="accordion" id="faq">
                    @foreach($faqs as $i => [$question, $answer])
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
<section class="py-5 bg-light text-center">
    <div class="container">
        <h2 class="h3 fw-bold mb-3">Vuoi vedere il tuo gestionale prima di decidere?</h2>
        <p class="text-muted mb-4">Raccontaci come lavori: entro 48 ore ricevi un prototipo gratuito, senza impegno.</p>
        <a href="{{ route('home') }}#preventivo" class="btn btn-primary btn-lg">
            <i class="fas fa-rocket me-2"></i>Richiedi il prototipo gratuito
        </a>
    </div>
</section>

<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'FAQPage',
            'mainEntity' => array_map(fn ($faq) => [
                '@type' => 'Question',
                'name' => $faq[0],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq[1]],
            ], $faqs),
        ],
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Software gestionale', 'item' => route('software-gestionale')],
            ],
        ],
    ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
@endsection
