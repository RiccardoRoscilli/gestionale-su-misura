@extends('layouts.app')

@section('title', 'Menu QR Gratis per Ristoranti: menu, ordini, eventi e pagamenti')
@section('description', 'Menu QR gratis per sempre, offerto da Gestionale Su Misura: carichi il menu in PDF o in foto e l\'IA legge tutti i piatti. Ordini da asporto, a domicilio e dal tavolo, eventi, pagamenti online e notifiche sul telefono.')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Header -->
            <div class="text-center mb-5">
                <h1 class="display-4 fw-bold mb-3">
                    <i class="fas fa-utensils text-warning me-3"></i>
                    Menu QR: il servizio gratuito per il tuo ristorante
                </h1>
                <p class="lead text-muted">
                    Non è una demo: è un servizio vero, offerto gratis per sempre da Gestionale Su Misura.
                    Carica il menu che hai già, in PDF o in foto (JPG): l'intelligenza artificiale legge tutti i piatti, con categorie, prezzi e descrizioni, e il listino è pronto.
                    Da lì prendi ordini da asporto, a domicilio e dal tavolo, gestisci gli eventi come Natale, Capodanno e San Valentino, incassi online e, se il cliente installa l'app del tuo locale, gli mandi le notifiche sul telefono.
                </p>
            </div>

            <!-- Iscrizione gratuita -->
            <div class="card border-warning shadow mb-4">
                <div class="card-body p-4 text-center">
                    <span class="badge bg-success fs-6 mb-3">Gratis per sempre</span>
                    <h2 class="h3 fw-bold mb-3">Crea il menu del tuo locale, senza costi</h2>
                    <p class="text-muted mb-4">
                        Il menu QR è gratis per sempre: nessuna carta di credito, ti serve solo un indirizzo email.
                        Il QR code resta lo stesso anche quando aggiorni il menu.
                    </p>
                    <a href="https://menu-demo.gestionale-su-misura.com/register"
                       target="_blank"
                       class="btn btn-success btn-lg px-5 py-3">
                        <i class="fas fa-user-plus me-2"></i>
                        Registrati gratis
                    </a>
                    <p class="text-muted mt-3 mb-0 small">
                        Vuoi prima vedere come funziona? Più sotto trovi un account di prova già compilato.
                    </p>
                </div>
            </div>

            <!-- Descrizione -->
            <div class="card shadow-sm mb-4">
                <div class="card-body p-4">
                    <h3 class="h4 mb-3">
                        <i class="fas fa-info-circle text-warning me-2"></i>
                        Cosa puoi fare con Menu QR
                    </h3>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-2"></i>
                            <strong>Menu letto dall'IA:</strong> carichi il menu in PDF o in foto (JPG, PNG, anche più pagine) e l'intelligenza artificiale legge tutti i piatti con categorie, prezzi e descrizioni; tu controlli e pubblichi
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-2"></i>
                            <strong>Piatti e prezzi:</strong> categorie e piatti con prezzo, descrizione e i 14 allergeni di legge
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-2"></i>
                            <strong>Menu generato da solo:</strong> scegli pizzeria, trattoria, paninoteca o bar e trovi già pizze, primi, panini, hamburger, fritti e bevande; resta in bozza finché non lo pubblichi
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-2"></i>
                            <strong>Esauriti e piatti spenti:</strong> un piatto finito resta barrato; quelli che non fai più li spegni senza cancellarli
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-2"></i>
                            <strong>Aggiornamenti istantanei:</strong> ogni modifica è subito online e il QR code resta sempre lo stesso
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-2"></i>
                            <strong>Pronto da stampare:</strong> fogli A4 con 4 o 12 QR code, a colori o in bianco e nero, e il menu in PDF
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-2"></i>
                            <strong>Nessuna app da scaricare:</strong> i clienti inquadrano il QR e vedono il menu nel browser del telefono, anche in inglese, tedesco, francese e spagnolo
                        </li>
                    </ul>

                    <h4 class="h5 mt-4 mb-3">Quando vuoi fare di più, attivi i moduli</h4>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <i class="fas fa-shopping-bag text-warning me-2"></i>
                            <strong>Asporto:</strong> il cliente sceglie i piatti dal menu, ordina e passa a ritirare; l'ordine ti arriva sul tablet
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-motorcycle text-warning me-2"></i>
                            <strong>Domicilio:</strong> ordini con consegna a casa, zone e costi di consegna decisi da te
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-chair text-warning me-2"></i>
                            <strong>Tavoli:</strong> i clienti si siedono e ordinano dal telefono, la comanda arriva in cucina; il conto si paga dal tavolo, tutto insieme, alla romana o ognuno il suo
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-glass-cheers text-warning me-2"></i>
                            <strong>Eventi:</strong> menu di Natale, Capodanno, San Valentino e Pasqua, con prenotazione dei posti e caparra online
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-bell text-warning me-2"></i>
                            <strong>App e notifiche:</strong> il cliente installa l'app del tuo locale, con il tuo logo, e tu gli mandi offerte e avvisi sul telefono
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-credit-card text-warning me-2"></i>
                            <strong>Pagamenti online:</strong> ordini, conti e caparre si pagano con carta o con il wallet del telefono; i soldi arrivano direttamente sul tuo conto, senza percentuali nostre
                        </li>
                    </ul>
                    <p class="text-muted small mb-0">
                        Ogni modulo si prova gratis per 30 giorni, poi costa 9,99 € + IVA al mese, senza vincoli: lo spegni quando vuoi e il menu QR resta gratis.
                    </p>
                    <p class="text-muted small mb-0 mt-2">
                        La comanda si stampa dal browser con il tasto stampa, su qualsiasi stampante (anche termica da 80 mm).
                        La <strong>stampa automatica</strong> delle comande, collegata direttamente alla tua stampante termica, è una personalizzazione:
                        non è compresa nei moduli e la preventiviamo a parte, dopo aver verificato il modello di stampante che hai.
                    </p>
                </div>
            </div>

            <!-- Credenziali di Accesso -->
            <div class="card shadow-sm border-warning mb-4">
                <div class="card-header bg-warning text-dark">
                    <h3 class="h5 mb-0">
                        <i class="fas fa-key me-2"></i>
                        Prova con l'account dimostrativo
                    </h3>
                </div>
                <div class="card-body p-4">
                    <p class="mb-3">Se vuoi provarlo prima di registrarti, c'è un locale di prova già compilato:</p>
                    
                    <!-- Admin -->
                    <div class="mb-4 p-3 bg-light rounded">
                        <h5 class="h6 text-warning mb-2">
                            <i class="fas fa-user-shield me-2"></i>
                            Amministratore Ristorante
                        </h5>
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <strong>Email:</strong>
                                <code class="ms-2">admin@demo.it</code>
                            </div>
                            <div class="col-md-6 mb-2">
                                <strong>Password:</strong>
                                <code class="ms-2">demo123</code>
                            </div>
                        </div>
                        <small class="text-muted">Accesso al pannello: piatti e prezzi, esauriti, menu generato da solo, QR code e PDF da stampare</small>
                    </div>

                    <!-- Cliente -->
                    <div class="p-3 bg-light rounded">
                        <h5 class="h6 text-warning mb-2">
                            <i class="fas fa-mobile-alt me-2"></i>
                            Cliente (Visualizzazione Menu)
                        </h5>
                        <p class="mb-2">
                            <strong>Accesso pubblico:</strong> Scansiona il QR code per visualizzare il menu
                        </p>
                        <p class="mb-2">
                            <a href="https://menu-demo.gestionale-su-misura.com/m/trattoria-da-gino-demo" target="_blank" class="link-warning fw-semibold">
                                <i class="fas fa-eye me-1"></i>Guarda un menu di esempio come lo vede il cliente
                            </a>
                        </p>
                        <small class="text-muted">Nessuna registrazione richiesta - basta scansionare il QR code con la fotocamera dello smartphone</small>
                    </div>
                </div>
            </div>

            <!-- Pulsante Accesso Demo -->
            <div class="text-center">
                <a href="https://menu-demo.gestionale-su-misura.com" 
                   target="_blank" 
                   class="btn btn-warning btn-lg px-5 py-3">
                    <i class="fas fa-external-link-alt me-2"></i>
                    Entra nel locale di prova
                </a>
                <p class="text-muted mt-3 small">
                    <i class="fas fa-info-circle me-1"></i>
                    Si aprirà in una nuova finestra
                </p>
            </div>

            <!-- Funzionalità Aggiuntive -->
            <div class="alert alert-warning mt-4">
                <h5 class="alert-heading">
                    <i class="fas fa-star me-2"></i>
                    Perché conviene
                </h5>
                <ul class="mb-0">
                    <li><strong>Veloce:</strong> carichi il menu in PDF o in foto e l'IA legge tutti i piatti, oppure il menu si genera da solo: in pochi minuti sei online</li>
                    <li><strong>Sempre aggiornato:</strong> cambi un prezzo o segni un piatto esaurito anche dal telefono, durante il servizio</li>
                    <li><strong>Allergeni in ordine:</strong> per ogni piatto scegli tra i 14 allergeni di legge, visibili ai clienti e nel PDF</li>
                    <li><strong>Economico:</strong> il menu QR è gratis per sempre e nessuna ristampa: il QR code sui tavoli resta lo stesso</li>
                    <li><strong>Senza commissioni:</strong> a differenza delle piattaforme di delivery, sugli ordini e sui pagamenti non prendiamo nessuna percentuale</li>
                    <li><strong>Più lingue:</strong> il menu si traduce in inglese, tedesco, francese e spagnolo</li>
                </ul>
            </div>

            <!-- Note -->
            <div class="alert alert-info mt-4">
                <h5 class="alert-heading">
                    <i class="fas fa-lightbulb me-2"></i>
                    Nota
                </h5>
                <p class="mb-0">
                    L'account di prova è condiviso e i suoi dati vengono azzerati periodicamente: usalo solo per fare prove.
                    Per il menu del tuo locale <a href="https://menu-demo.gestionale-su-misura.com/register" target="_blank" class="alert-link">registrati gratis</a>:
                    il tuo account e i tuoi menu restano tuoi e non vengono mai cancellati.
                </p>
            </div>

            <!-- Torna alla Home -->
            <div class="text-center mt-4">
                <a href="{{ route('home') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>
                    Torna alla Home
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
