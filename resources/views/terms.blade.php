@extends('layouts.app')

@section('title', 'Termini di Servizio - Gestionale Su Misura')
@section('description', 'Termini di Servizio di Gestionale Su Misura - Condizioni di utilizzo dei nostri servizi')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white">
                    <h1 class="h3 mb-0">
                        <i class="fas fa-file-contract me-2"></i>
                        Termini di Servizio
                    </h1>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-4">
                        <strong>Ultimo aggiornamento:</strong> {{ date('d/m/Y') }}
                    </p>

                    <h2 class="h4 mb-3">1. Informazioni Generali</h2>
                    <p>
                        I presenti Termini di Servizio regolano l'utilizzo del sito web e dei servizi 
                        offerti da <strong>PromoWeb Studio di R. Roscilli</strong>, con sede in 
                        Via Molfetta 24, 00171 Roma, P.I. 10587780585.
                    </p>

                    <h2 class="h4 mb-3 mt-4">2. Accettazione dei Termini</h2>
                    <p>
                        Utilizzando il nostro sito web e i nostri servizi, accetti automaticamente 
                        questi Termini di Servizio. Se non accetti questi termini, ti preghiamo 
                        di non utilizzare i nostri servizi.
                    </p>

                    <h2 class="h4 mb-3 mt-4">3. Servizi Offerti</h2>
                    <p>Offriamo i seguenti servizi:</p>
                    <ul>
                        <li><strong>Sviluppo Software Personalizzato:</strong> Creazione di gestionali su misura</li>
                        <li><strong>Consulenza Tecnica:</strong> Analisi delle esigenze aziendali</li>
                        <li><strong>Demo:</strong> Presentazione di soluzioni esistenti</li>
                        <li><strong>Hosting e Manutenzione:</strong> Servizi di hosting e supporto tecnico</li>
                        <li><strong>Menu QR:</strong> Menu digitale con QR code per ristoranti, gratuito per sempre (vedi il punto 13)</li>
                    </ul>

                    <h2 class="h4 mb-3 mt-4">4. Processo di Sviluppo</h2>
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Fase 1: Analisi</h5>
                            <ul>
                                <li>Raccolta requisiti</li>
                                <li>Prototipo gratuito in 48 ore</li>
                                <li>Proposta a prezzo fisso con data di consegna</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h5>Fase 2: Sviluppo</h5>
                            <ul>
                                <li>Sviluppo con AI</li>
                                <li>Test e validazione</li>
                                <li>Consegna demo</li>
                            </ul>
                        </div>
                    </div>

                    <h2 class="h4 mb-3 mt-4">5. Prezzi e Pagamenti</h2>
                    <div class="alert alert-info">
                        <h5><i class="fas fa-euro-sign me-2"></i>Pacchetti a Prezzo Fisso</h5>
                        <ul class="mb-0">
                            <li><strong>Start</strong>: €2.900, consegna in 2 settimane</li>
                            <li><strong>Business</strong>: €5.900, consegna in 4 settimane</li>
                            <li><strong>ERP</strong>: da €9.900, consegna in 6–8 settimane</li>
                            <li>Prezzi IVA esclusa; prezzo e data di consegna definiti nella proposta commerciale</li>
                            <li><strong>Garanzia velocità</strong>: per ogni settimana di ritardo imputabile a noi, un mese di hosting gratuito</li>
                            <li>Pagamento anticipato del 50% all'accettazione</li>
                            <li>Saldo alla consegna della demo funzionante</li>
                            <li>Hosting fatturato mensilmente</li>
                            <li>Nuove funzionalità e modifiche successive alla consegna sono preventivate a parte, secondo specifiche</li>
                        </ul>
                    </div>

                    <h2 class="h4 mb-3 mt-4">6. Hosting e Manutenzione</h2>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Piano</th>
                                    <th>Prezzo Mensile</th>
                                    <th>Caratteristiche</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><strong>Base</strong></td>
                                    <td>€50/mese</td>
                                    <td>Fino a 10 utenti, SSL, backup giornalieri, aggiornamenti di sicurezza</td>
                                </tr>
                                <tr>
                                    <td><strong>Professionale</strong></td>
                                    <td>€75/mese</td>
                                    <td>Fino a 30 utenti, storage documenti esteso, backup multipli</td>
                                </tr>
                                <tr>
                                    <td><strong>Dedicato</strong></td>
                                    <td>€100/mese</td>
                                    <td>Utenti illimitati, server dedicato, backup ridondanti</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <h2 class="h4 mb-3 mt-4">7. Proprietà Intellettuale e Dati</h2>
                    <p>
                        Il software, il codice sorgente e tutti i diritti di proprietà intellettuale restano
                        di PromoWeb Studio, anche dopo il pagamento dello sviluppo. Al cliente è concessa una
                        licenza d'uso del gestionale realizzato per lui, non trasferibile, per tutta la durata
                        del servizio di hosting, senza costi per utente o per postazione.
                    </p>
                    <p>
                        I dati inseriti nel gestionale (clienti, documenti, vendite, magazzino e simili) restano
                        di proprietà del cliente. Se il servizio di hosting termina, su richiesta inviata entro
                        30 giorni consegniamo al cliente una copia completa dei suoi dati in formato Excel o CSV.
                        Ci riserviamo il diritto di utilizzare le competenze e le metodologie sviluppate per
                        progetti futuri.
                    </p>

                    <h2 class="h4 mb-3 mt-4">8. Garanzie e Limitazioni</h2>
                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="text-success">Garanzie</h5>
                            <ul>
                                <li>Software funzionante come specificato</li>
                                <li>Supporto tecnico per 30 giorni</li>
                                <li>Correzione bug gratuita per 90 giorni</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h5 class="text-warning">Limitazioni</h5>
                            <ul>
                                <li>Non garantiamo tempi di sviluppo fissi</li>
                                <li>Modifiche ai requisiti possono comportare costi aggiuntivi</li>
                                <li>Responsabilità limitata al valore del contratto</li>
                            </ul>
                        </div>
                    </div>

                    <h2 class="h4 mb-3 mt-4">9. Cancellazione e Rimborsi</h2>
                    <ul>
                        <li><strong>Prima dell'inizio sviluppo:</strong> Rimborso completo</li>
                        <li><strong>Durante lo sviluppo:</strong> Rimborso proporzionale al lavoro non svolto</li>
                        <li><strong>Dopo la consegna:</strong> Nessun rimborso, solo supporto tecnico</li>
                        <li><strong>Hosting:</strong> Cancellabile con preavviso di 30 giorni</li>
                    </ul>

                    <h2 class="h4 mb-3 mt-4">10. Responsabilità del Cliente</h2>
                    <p>Il cliente si impegna a:</p>
                    <ul>
                        <li>Fornire informazioni accurate e complete</li>
                        <li>Collaborare attivamente durante lo sviluppo</li>
                        <li>Testare tempestivamente le demo fornite</li>
                        <li>Rispettare i termini di pagamento</li>
                        <li>Utilizzare il software in modo legale</li>
                    </ul>

                    <h2 class="h4 mb-3 mt-4">11. Modifiche ai Termini</h2>
                    <p>
                        Ci riserviamo il diritto di modificare questi Termini di Servizio in qualsiasi momento. 
                        Le modifiche saranno pubblicate su questa pagina e entreranno in vigore immediatamente.
                    </p>

                    <h2 class="h4 mb-3 mt-4">12. Legge Applicabile</h2>
                    <p>
                        Questi Termini di Servizio sono regolati dalla legge italiana. 
                        Per qualsiasi controversia sarà competente il Foro di Roma.
                    </p>

                    <h2 class="h4 mb-3 mt-4" id="menu-qr">13. Menu QR gratuito</h2>
                    <p>
                        Il servizio Menu QR, su <strong>menu-demo.gestionale-su-misura.com</strong>, permette a ristoranti,
                        pizzerie e bar di pubblicare il proprio menu digitale e di stampare il relativo QR code.
                    </p>
                    <ul>
                        <li><strong>Gratis per sempre:</strong> il servizio è gratuito, senza abbonamento e senza carta di credito.
                            Le funzioni già incluse non diventeranno mai a pagamento.</li>
                        <li><strong>Moduli:</strong> i moduli Asporto, Domicilio, Tavoli, Eventi e App e notifiche costano 9,99 € + IVA al mese ciascuno,
                            si attivano solo su richiesta del ristorante, si provano gratis per 30 giorni e non hanno vincoli di durata.
                            Non applichiamo percentuali sugli ordini ricevuti né sulle prenotazioni e caparre degli eventi.</li>
                        <li><strong>Funzioni su misura:</strong> eventuali funzioni aggiuntive richieste dal ristorante
                            (per esempio il collegamento alla cassa o la stampa automatica delle comande su stampante termica) sono preventivate a parte e solo su richiesta.
                            Per le stampanti termiche il preventivo si fa dopo aver verificato il modello in uso nel locale.</li>
                        <li><strong>Contenuti:</strong> il ristorante è responsabile di quanto pubblica nel proprio menu
                            (piatti, prezzi, allergeni, immagini) e garantisce di averne i diritti.</li>
                        <li><strong>Uso corretto:</strong> possiamo sospendere o rimuovere account usati per spam, contenuti illeciti
                            o scopi diversi dalla pubblicazione di un menu.</li>
                        <li><strong>I tuoi dati:</strong> menu e dati caricati restano del ristorante, che può cancellare
                            il proprio account in qualsiasi momento dal profilo.</li>
                        <li><strong>Lettura automatica del menu:</strong> se carichi il PDF o le foto del menu per farlo leggere,
                            i file vengono inviati al servizio di intelligenza artificiale Gemini di Google, che estrae piatti e prezzi,
                            e poi vengono cancellati dai nostri server. Secondo le condizioni del servizio gratuito di Google, i contenuti
                            inviati possono essere usati da Google per migliorare i propri prodotti: carica solo il menu, senza dati personali.
                            I piatti letti vanno sempre controllati prima di pubblicarli; gli allergeni li indica il ristorante.</li>
                        <li><strong>Account dimostrativo:</strong> l'account demo è condiviso e i suoi dati vengono azzerati periodicamente.
                            Gli account registrati non vengono mai azzerati.</li>
                        <li><strong>Menzione:</strong> i menu pubblicati riportano la dicitura "Powered by Gestionale Su Misura".</li>
                    </ul>

                    <h2 class="h4 mb-3 mt-4">14. Contatti</h2>
                    <div class="alert alert-primary">
                        <h5><i class="fas fa-phone me-2"></i>Hai domande?</h5>
                        <p class="mb-2">Contattaci per qualsiasi chiarimento sui nostri Termini di Servizio:</p>
                        <ul class="mb-0">
                            <li><strong>Email:</strong> <a href="mailto:info@modulioscommerce.com">info@modulioscommerce.com</a></li>
                            <li><strong>WhatsApp:</strong> <a href="https://wa.me/393282914852" target="_blank">+39 328 291 4852</a></li>
                            <li><strong>Indirizzo:</strong> Via Molfetta 24, 00171 Roma</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection