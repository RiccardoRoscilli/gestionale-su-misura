@extends('layouts.app')

@section('title', 'Menu Digitale con QR Code Gratis per Ristoranti')
@section('description', 'Menu digitale con QR code gratis per ristoranti, pizzerie e bar: piatti, prezzi e allergeni, modelli pronti, esauriti con un tocco e QR da stampare.')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Header -->
            <div class="text-center mb-5">
                <h1 class="display-4 fw-bold mb-3">
                    <i class="fas fa-utensils text-warning me-3"></i>
                    Menu Digitale Gratis per il tuo Ristorante
                </h1>
                <p class="lead text-muted">
                    Scegli pizzeria, trattoria, paninoteca o bar e il menu si genera da solo con le pizze e i piatti più diffusi. Correggi i prezzi, stampi il QR code e lo aggiorni quando vuoi. Gratis, per sempre.
                </p>
            </div>

            <!-- Iscrizione gratuita -->
            <div class="card border-warning shadow mb-4">
                <div class="card-body p-4 text-center">
                    <span class="badge bg-success fs-6 mb-3">Gratis per sempre</span>
                    <h2 class="h3 fw-bold mb-3">Crea il menu del tuo locale, senza costi</h2>
                    <p class="text-muted mb-4">
                        Nessun abbonamento e nessuna carta di credito: ti serve solo un indirizzo email.
                        Il QR code resta lo stesso anche quando aggiorni il menu.
                    </p>
                    <a href="https://menu-demo.gestionale-su-misura.com/register"
                       target="_blank"
                       class="btn btn-success btn-lg px-5 py-3">
                        <i class="fas fa-user-plus me-2"></i>
                        Registrati gratis
                    </a>
                    <p class="text-muted mt-3 mb-0 small">
                        Vuoi prima vedere come funziona? Più sotto trovi la demo con i dati di prova.
                    </p>
                </div>
            </div>

            <!-- Descrizione -->
            <div class="card shadow-sm mb-4">
                <div class="card-body p-4">
                    <h3 class="h4 mb-3">
                        <i class="fas fa-info-circle text-warning me-2"></i>
                        Cosa puoi fare nella demo
                    </h3>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-2"></i>
                            <strong>Piatti e prezzi:</strong> categorie e piatti con prezzo, descrizione e i 14 allergeni di legge, oppure il menu in PDF che hai già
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
                            <strong>Nessuna app:</strong> i clienti inquadrano il QR e vedono il menu nel browser del telefono
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Credenziali di Accesso -->
            <div class="card shadow-sm border-warning mb-4">
                <div class="card-header bg-warning text-dark">
                    <h3 class="h5 mb-0">
                        <i class="fas fa-key me-2"></i>
                        Credenziali di Accesso
                    </h3>
                </div>
                <div class="card-body p-4">
                    <p class="mb-3">Puoi accedere alla demo con i seguenti account:</p>
                    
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
                    Accedi alla Demo
                </a>
                <p class="text-muted mt-3 small">
                    <i class="fas fa-info-circle me-1"></i>
                    La demo si aprirà in una nuova finestra
                </p>
            </div>

            <!-- Funzionalità Aggiuntive -->
            <div class="alert alert-warning mt-4">
                <h5 class="alert-heading">
                    <i class="fas fa-star me-2"></i>
                    Vantaggi del Sistema
                </h5>
                <ul class="mb-0">
                    <li><strong>Veloce:</strong> il menu si genera da solo, o carichi il PDF che hai già, e in pochi minuti sei online</li>
                    <li><strong>Sempre aggiornato:</strong> cambi un prezzo o segni un piatto esaurito anche dal telefono, durante il servizio</li>
                    <li><strong>Allergeni in ordine:</strong> per ogni piatto scegli tra i 14 allergeni di legge, visibili ai clienti e nel PDF</li>
                    <li><strong>Economico:</strong> nessuna ristampa del menu, il QR code sui tavoli resta lo stesso</li>
                    <li><strong>Più lingue:</strong> puoi creare un menu per ogni lingua, ognuno con il suo QR code</li>
                </ul>
            </div>

            <!-- Note -->
            <div class="alert alert-info mt-4">
                <h5 class="alert-heading">
                    <i class="fas fa-lightbulb me-2"></i>
                    Nota
                </h5>
                <p class="mb-0">
                    L'account demo è condiviso e i suoi dati vengono azzerati periodicamente: usalo per fare prove.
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
