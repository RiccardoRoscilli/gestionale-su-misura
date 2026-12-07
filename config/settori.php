<?php

/*
|--------------------------------------------------------------------------
| Pagine per settore
|--------------------------------------------------------------------------
| Ogni voce genera una pagina pubblica /{slug} (vedi routes/web.php) ed è
| inclusa nella sitemap. I testi descrivono solo funzioni presenti nelle
| demo reali: se una demo cambia, aggiornare anche qui.
*/

return [

    'gestionale-negozio' => [
        'title' => 'Gestionale su Misura per Negozi: Cassa, POS e Magazzino',
        'description' => 'Gestionale su misura per negozi: cassa fiscale, rendiresto, POS e Tap to Pay, magazzino, DDT e presenze con QR code, tutto col lettore di codici a barre.',
        'h1' => 'Il gestionale del tuo negozio, costruito su come lavori tu',
        'lead' => 'Non un programma in scatola da adattare, ma un gestionale fatto sulle tue indicazioni: cassa fiscale, rendiresto, POS e Tap to Pay, magazzino, riordino, fornitori e presenze, tutto con il lettore di codici a barre. Il più recente l\'abbiamo consegnato in meno di 15 giorni.',
        'icon' => 'fa-cash-register',
        'color' => 'success',
        'features_intro' => 'Le funzioni che un titolare di negozio ci ha chiesto e che abbiamo realizzato per lui. Il tuo gestionale avrà le tue.',
        'problems' => [
            'Hai provato i programmi di cassa pronti, ma ti obbligano a lavorare come vogliono loro e quello che ti serve davvero è un modulo extra, o non c\'è.',
            'Le giacenze non sono aggiornate, gli ordini ai fornitori si fanno a occhio e la merce in arrivo si controlla su carta.',
            'Entrate e uscite dei commessi si segnano su un foglio, e a fine mese le ore vanno ricontate a mano.',
        ],
        'features' => [
            ['fa-cash-register', 'Cassa fiscale', 'Lo scontrino parte dal gestionale verso il registratore telematico, senza ribattere gli importi.'],
            ['fa-coins', 'Cassa rendiresto', 'Collegata alla cassa automatica: il cliente inserisce i contanti e il resto esce da solo, senza errori.'],
            ['fa-credit-card', 'POS e Tap to Pay', 'Con i POS collegabili l\'importo arriva da solo al terminale; in più si può incassare avvicinando la carta al telefono.'],
            ['fa-barcode', 'Tutto col lettore', 'Vendita, carico, inventario e controllo della merce in arrivo si fanno leggendo il codice a barre.'],
            ['fa-boxes', 'Magazzino', 'Giacenze aggiornate a ogni vendita e a ogni arrivo di merce.'],
            ['fa-magic', 'Riordino proposto dalle vendite', 'Il gestionale guarda quanto hai venduto e le scorte minime, e ti propone da solo i prodotti da riordinare e le quantità.'],
            ['fa-truck', 'Ordini e DDT', 'Ordini ai fornitori dal gestionale; all\'arrivo spunti il DDT leggendo i codici e vedi subito cosa manca.'],
            ['fa-gift', 'Prodotti omaggio', 'In cassa la commessa aggiunge un omaggio scelto tra i prodotti che decidi tu: esce dal magazzino ma non finisce sullo scontrino, e a fine giornata sai quanti ne hai regalati.'],
            ['fa-qrcode', 'Presenze con badge QR', 'Ogni dipendente ha un badge con QR code: lo legge con lo stesso lettore della cassa e registra entrata e uscita.'],
            ['fa-user-shield', 'Ruoli e permessi', 'Il titolare vede tutto, i commessi solo quello che serve per lavorare.'],
        ],
        'sections' => [
            [
                'icon' => 'fa-ruler-combined',
                'title' => 'Su misura, non una scatola pronta',
                'text' => [
                    'I software di cassa a canone sono pensati per andare bene a tutti i negozi, quindi a nessuno in particolare. Costano poco finché ti basta lo scontrino; quando ti servono il collegamento alla cassa automatica, il riordino calcolato sulle vendite o le presenze, diventano moduli extra, oppure non esistono e si torna a fogli ed Excel.',
                    'Noi partiamo dal contrario: sei tu a dirci come lavora il tuo negozio, e il gestionale lo segue. Le schermate, i passaggi in cassa, le regole per i riordini e i controlli sulla merce sono quelli che decidi tu.',
                ],
                'points' => [
                    'Lo costruiamo sulle tue indicazioni, partendo da un prototipo gratuito in 48 ore',
                    'Ci sono solo le funzioni che usi, senza menu inutili da imparare',
                    'Scegli tu marca e modello del registratore telematico, e la banca o il circuito per i pagamenti con carta',
                    'Quando cambia il tuo modo di lavorare, cambia anche il gestionale',
                    'Nessuna licenza per postazione, e i dati del negozio restano tuoi',
                ],
            ],
            [
                'icon' => 'fa-store',
                'title' => 'Un caso reale: gestionale completo in meno di 15 giorni',
                'text' => [
                    'Un negozio al dettaglio ci ha chiesto di mettere insieme quello che prima stava in posti diversi: registratore di cassa, POS, contanti, magazzino e ordini ai fornitori. In meno di 15 giorni il gestionale era al lavoro in negozio.',
                    'Oggi il commesso legge il codice a barre, il gestionale prepara lo scontrino e manda l\'importo al metodo di pagamento scelto: contanti nella cassa rendiresto, carta sul POS o Tap to Pay sul telefono. Ogni vendita scarica il magazzino; quando la merce arriva, il DDT si spunta leggendo i codici dei prodotti.',
                ],
                'points' => [
                    'Una sola schermata per vendere e incassare, qualunque sia il metodo di pagamento',
                    'Nessun importo ribattuto a mano tra cassa, POS e rendiresto',
                    'Giacenze che si aggiornano a ogni vendita e a ogni arrivo',
                    'Proposta di riordino calcolata sulle vendite, ordini ai fornitori e controllo dei DDT con il lettore',
                    'Presenze col badge QR letto dallo stesso lettore della cassa, con le ore del mese pronte in Excel',
                ],
            ],
            [
                'icon' => 'fa-sync-alt',
                'title' => 'Dall\'ordine al fornitore allo scaffale',
                'text' => 'Il ciclo della merce resta tutto nel gestionale, senza passaggi su carta:',
                'points' => [
                    'Il gestionale propone da solo cosa riordinare, in base alle vendite e alle scorte minime',
                    'Scegli per quanti giorni di vendita vuoi coprirti, controlli la proposta e aggiungi o togli prodotti con un clic',
                    'Quando arriva la merce apri il DDT e leggi i codici a barre dei prodotti',
                    'Il gestionale segnala subito cosa manca rispetto al documento',
                    'Confermato l\'arrivo, le giacenze si aggiornano da sole',
                ],
            ],
        ],
        'custom' => 'Ogni negozio è diverso: possiamo aggiungere gift card nominative con QR code (residuo consultabile dal telefono e trasferibile su una nuova card se si perde), collegare il tuo e-commerce, gestire più punti vendita, carte fedeltà, resi, fatture elettroniche e il collegamento al software del commercialista.',
        'faqs' => [
            ['Devo comprare un registratore di cassa particolare?', 'No, scegli tu marca e modello del registratore telematico: i modelli in commercio si possono comandare dal computer, e il gestionale gli manda lo scontrino già pronto. Se ne hai già uno in negozio, partiamo da quello.'],
            ['Posso scegliere la banca e il POS che voglio?', 'Sì, non ti leghiamo a nessun circuito. Se il tuo fornitore permette di collegare il POS a un programma, come MultiSafepay o SumUp, l\'importo arriva al terminale da solo e il pagamento si registra in automatico. Con gli altri POS funziona lo stesso: l\'unica differenza è che l\'importo va digitato a mano sul terminale. In più puoi incassare con Tap to Pay sul telefono.'],
            ['Che cos\'è la cassa rendiresto?', 'È una cassa automatica per i contanti: il cliente inserisce banconote e monete e il resto esce da solo. Il gestionale le comunica l\'importo da incassare, così non si sbaglia il resto.'],
            ['Come funziona la rilevazione presenze con QR code?', 'Ogni dipendente ha un badge numerato con il suo QR code. Arrivando in negozio lo legge con il lettore e il gestionale registra l\'entrata; a fine turno lo rilegge per l\'uscita. Si timbra solo dalle postazioni del negozio abilitate. Il titolare vede le ore del mese per persona, corregge una timbratura dimenticata (resta scritto chi l\'ha modificata) ed esporta tutto in Excel. Se un badge si perde, lo disattivi e ne stampi uno nuovo.'],
            ['Come fa il gestionale a sapere cosa riordinare?', 'Per ogni prodotto conosce le vendite recenti, la giacenza, la merce già in arrivo e la scorta minima. Da questi dati calcola per quanti giorni basta quello che hai e propone le quantità da ordinare per coprire il periodo che scegli. Tu controlli la proposta e mandi l\'ordine. Vedi anche i prodotti più venduti e quelli fermi in magazzino.'],
            ['Serve un lettore di codici a barre particolare?', 'No, funzionano i comuni lettori USB o Bluetooth. Lo stesso lettore si usa in cassa, per il controllo dei DDT e per timbrare le presenze con il badge QR.'],
            ['Quanto tempo serve?', 'Il prototipo arriva entro 48 ore, gratis. Il negozio del nostro esempio usava il gestionale completo in meno di 15 giorni; i tempi dipendono da quante funzioni e collegamenti servono.'],
            ['Perché non un software di cassa già pronto?', 'Se ti basta battere lo scontrino, un programma pronto a canone va benissimo. Il su misura conviene quando sai già come vuoi lavorare e i pacchetti non ci arrivano: collegamenti a hardware particolari, riordino sulle tue regole, controlli sulla merce, presenze, procedure tue. Invece di adattare il negozio al programma, adattiamo il programma al negozio.'],
            ['Quanto costa?', 'Dipende da cosa ti serve, e lo sai prima di iniziare: lo sviluppo è a prezzo fisso, scritto nel contratto con la data di consegna. Si parte da €2.900 per un gestionale semplice; un progetto completo come quello del nostro esempio, con cassa, POS, magazzino, fornitori e presenze, rientra nel pacchetto ERP, da €9.900. Dopo lo sviluppo paghi solo il canone di hosting, senza licenze per postazione.'],
        ],
    ],


    'gestionale-imprese-di-pulizie' => [
        'title' => 'Gestionale per Imprese di Pulizie | Gestionale Su Misura',
        'description' => 'Gestionale per imprese di pulizie: clienti e sedi, interventi, operatori e inventario materiali. Demo gratuita e sviluppo su misura a prezzo fisso.',
        'h1' => 'Gestionale per Imprese di Pulizie',
        'lead' => 'Clienti, sedi, interventi, operatori e materiali in un unico software nel cloud, al posto di fogli Excel, chat e agende di carta.',
        'icon' => 'fa-broom',
        'color' => 'primary',
        'problems' => [
            'Gli interventi sono pianificati su Excel o WhatsApp e ogni cambio di turno diventa un giro di telefonate.',
            'Non sai con certezza chi è andato dove, quando e per quanto tempo.',
            'Prodotti e attrezzature finiscono senza preavviso perché le giacenze non sono aggiornate.',
        ],
        'features' => [
            ['fa-building', 'Clienti e sedi', 'Anagrafica dei clienti con tutte le sedi operative da pulire, contatti e note.'],
            ['fa-calendar-alt', 'Pianificazione interventi', 'Programmi gli interventi per sede e li segui fino alla chiusura.'],
            ['fa-users', 'Operatori', 'Assegni gli operatori agli interventi e vedi il lavoro di ciascuno.'],
            ['fa-boxes', 'Inventario materiali', 'Giacenze di prodotti, attrezzature e macchinari sempre sotto controllo.'],
            ['fa-chart-bar', 'Dashboard e report', 'Statistiche e report operativi per decidere con i numeri.'],
            ['fa-user-shield', 'Ruoli e permessi', 'Amministratore, coordinatore e operatore vedono solo quello che serve.'],
        ],
        'custom' => 'Su questa base aggiungiamo quello che serve alla tua impresa: presenze con timbratura da telefono, checklist per ogni sede, foto prima/dopo, contratti e fatturazione, collegamento al tuo software di contabilità.',
        'demo' => ['route' => 'demo.pulizie', 'label' => 'Prova la demo Pulizie'],
        'faqs' => [
            ['Posso provarlo prima di decidere?', 'Sì: la demo è gratuita e senza registrazione, con dati di esempio. Inoltre, raccontandoci come lavori, entro 48 ore ricevi un prototipo con i tuoi dati di esempio.'],
            ['Gli operatori possono usarlo dal telefono?', 'Sì, il gestionale funziona nel browser di qualsiasi smartphone, senza installare nulla.'],
            ['Posso importare i miei clienti da Excel?', 'Sì, l\'importazione dei dati da Excel è inclusa in tutti i pacchetti.'],
            ['Quanto costa?', 'Lo sviluppo è a prezzo fisso, a partire da €2.900 con consegna in 2 settimane. L\'hosting nel cloud, con backup e sicurezza gestiti da noi, è un canone mensile separato.'],
        ],
    ],

    'gestionale-officina' => [
        'title' => 'Software Gestionale per Officina, Gommisti e Carrozzerie',
        'description' => 'Gestionale per officine, gommisti e carrozzerie: storico lavori per targa, QR code sul veicolo e preventivi PDF. Demo gratuita e prezzo fisso.',
        'h1' => 'Gestionale per Officina, Gommisti e Carrozzeria',
        'lead' => 'Veicoli, storico lavori e preventivi in un unico posto: ogni mezzo ha il suo QR code e la sua scheda, che officina, gommista e carrozzeria consultano in un attimo.',
        'icon' => 'fa-car',
        'color' => 'danger',
        'problems' => [
            'Lo storico dei lavori di un veicolo è sparso tra fogli, gestionali diversi e la memoria di chi c\'era.',
            'Preparare un preventivo con voci di lavoro e ricambi richiede troppo tempo.',
            'Officina, carrozzeria e gommista non condividono le informazioni sullo stesso mezzo.',
        ],
        'features' => [
            ['fa-car-side', 'Registro veicoli', 'Auto e moto con targa, proprietario e dati del mezzo, ricercabili in un attimo.'],
            ['fa-qrcode', 'QR code per veicolo', 'Ogni mezzo ha il suo QR code da stampare: lo scansioni e si apre la scheda.'],
            ['fa-history', 'Storico condiviso', 'La storia del veicolo resta in un unico posto, visibile alle attività della rete.'],
            ['fa-file-invoice', 'Preventivi in PDF', 'Voci di lavoro e ricambi, stati del preventivo e PDF da inviare al cliente.'],
            ['fa-store', 'Più attività', 'Officina auto e moto, carrozzeria, gommista e agenzia pratiche nello stesso gestionale.'],
            ['fa-user-shield', 'Ruoli e permessi', 'Amministratore, coordinatore e operatore vedono solo quello che serve.'],
        ],
        'sections' => [
            [
                'icon' => 'fa-circle-notch',
                'title' => 'Gestionale per gommisti',
                'text' => [
                    'Per un gommista conta sapere subito cosa è stato montato su ogni veicolo e quando. Cerchi la targa, o scansioni il QR code attaccato alla chiave, e hai davanti la scheda del mezzo con tutti gli interventi fatti: cambi gomme, equilibrature, convergenze, riparazioni.',
                    'Il preventivo si prepara in pochi minuti con le voci di lavoro e gli pneumatici, si segue negli stati (bozza, inviato, accettato) e si manda al cliente in PDF.',
                ],
                'points' => [
                    'Storico dei cambi gomme e dei lavori per ogni targa',
                    'QR code da attaccare alla chiave o all\'etichetta',
                    'Preventivi con voci di lavoro e pneumatici, in PDF',
                    'Gommista auto e gommista moto nello stesso gestionale',
                ],
                'custom' => 'deposito gomme stagionale con posizione in magazzino ed etichette, promemoria al cliente per il cambio estivo/invernale, giacenze di pneumatici e cerchi.',
            ],
            [
                'icon' => 'fa-spray-can',
                'title' => 'Gestionale per carrozzerie',
                'text' => [
                    'In carrozzeria ogni riparazione passa da un preventivo: voci di lavoro, ricambi e manodopera. Con il gestionale lo componi, lo aggiorni quando il cliente o il perito chiede modifiche e lo invii in PDF, senza rifarlo ogni volta da zero.',
                    'La storia del veicolo resta nella sua scheda: se lo stesso mezzo è passato dall\'officina della rete, la carrozzeria lo vede.',
                ],
                'points' => [
                    'Preventivi con voci di lavoro e ricambi, con stati e PDF',
                    'Scheda veicolo con lo storico di officina e carrozzeria',
                    'Carrozzeria auto e carrozzeria moto',
                ],
                'custom' => 'foto del danno prima e dopo, pratiche assicurative e perizie, ordini di lavoro per il reparto.',
            ],
        ],
        'custom' => 'Possiamo aggiungere agenda appuntamenti, promemoria di tagliandi e revisioni, magazzino ricambi, ordini di lavoro e collegamento alla fatturazione elettronica.',
        'demo' => ['route' => 'demo.officina', 'label' => 'Prova la demo Officina'],
        'faqs' => [
            ['A cosa serve il QR code sul veicolo?', 'Lo attacchi al mezzo o alla chiave: scansionandolo con il telefono si apre subito la scheda del veicolo con tutto lo storico.'],
            ['Va bene anche per un gommista?', 'Sì: nella demo il gommista è una delle attività previste, con storico lavori per targa e preventivi in PDF. Il deposito gomme stagionale non è nella demo: lo aggiungiamo su misura, con le posizioni del tuo magazzino.'],
            ['E per una carrozzeria?', 'Sì, la carrozzeria usa la stessa scheda veicolo e prepara i preventivi con voci di lavoro e ricambi. Foto dei danni e pratiche assicurative si aggiungono su misura.'],
            ['Funziona anche per una sola officina?', 'Sì. La gestione multi-attività è utile alle reti, ma il gestionale funziona anche per una singola officina, gommista o carrozzeria.'],
            ['Posso provarlo?', 'Sì, la demo è gratuita, con targhe e preventivi inventati che puoi modificare liberamente.'],
            ['Quanto costa?', 'Lo sviluppo è a prezzo fisso, a partire da €2.900 con consegna in 2 settimane. L\'hosting nel cloud è un canone mensile separato.'],
        ],
    ],

    'menu-digitale-qr-code' => [
        'title' => 'Menu Digitale con QR Code per Ristoranti e Pizzerie',
        'description' => 'Menu digitale con QR code gratis per ristoranti, pizzerie e bar: piatti, prezzi e allergeni sempre aggiornati e piatti esauriti con un tocco.',
        'h1' => 'Menu Digitale con QR Code per Ristoranti',
        'lead' => 'Gratis per sempre. Scegli pizzeria, trattoria, paninoteca o bar e il menu si genera da solo con le pizze e i piatti più diffusi: correggi i prezzi, togli quello che non fai, stampi il QR code e i clienti lo leggono dal telefono.',
        'icon' => 'fa-utensils',
        'color' => 'warning',
        'problems' => [
            'Ogni cambio di prezzo o di piatto significa ristampare i menu cartacei.',
            'Quando un piatto finisce bisogna avvisare ogni tavolo a voce.',
            'I clienti chiedono di vedere il menu e gli allergeni prima di sedersi o di ordinare da asporto.',
        ],
        'features' => [
            ['fa-utensils', 'Piatti, prezzi e allergeni', 'Inserisci categorie e piatti con prezzo, descrizione e i 14 allergeni di legge. Oppure carichi il menu che hai già in PDF.'],
            ['fa-pizza-slice', 'Il menu si genera da solo', 'Scegli pizzeria, trattoria, paninoteca o bar: trovi già pizze, primi, panini, hamburger, fritti e bevande con prezzi indicativi e allergeni. Correggi e pubblichi.'],
            ['fa-ban', 'Esauriti con un tocco', 'Un piatto finito resta nel menu barrato. Quelli che non fai più li spegni: spariscono ma restano salvati.'],
            ['fa-qrcode', 'Il QR non cambia mai', 'Ogni modifica è subito online e il QR code sui tavoli resta sempre lo stesso.'],
            ['fa-print', 'Pronto da stampare', 'Fogli A4 con 4 o 12 QR code, a colori o in bianco e nero, e il menu in PDF generato dai tuoi piatti.'],
            ['fa-mobile-alt', 'Nessuna app', 'I clienti aprono il menu nel browser del telefono: non devono installare nulla.'],
        ],
        'custom' => 'Su misura possiamo aggiungere ordini al tavolo, prenotazioni, menu in più lingue e collegamento alla cassa.',
        'demo' => ['route' => 'demo.menu', 'label' => 'Crea il tuo menu gratis'],
        'faqs' => [
            ['Quanto costa?', 'Niente: il menu digitale con QR code è gratis per sempre, senza abbonamento e senza carta di credito. Si pagano solo le funzioni su misura, se ti servono.'],
            ['Devo scrivere tutto il menu da zero?', 'No: scegli pizzeria, trattoria, paninoteca o bar e il menu si genera da solo con le pizze, i panini e i piatti più diffusi, dalla Margherita alla carbonara. Correggi prezzi e allergeni, spegni quello che non fai e pubblichi. Finché non pubblichi, i clienti non lo vedono.'],
            ['Posso cambiare il menu quando voglio?', 'Sì: cambi piatti e prezzi dal pannello, anche dal telefono, e il menu si aggiorna subito. Il QR code resta lo stesso, non devi ristampare nulla.'],
            ['Posso indicare gli allergeni?', 'Sì: per ogni piatto scegli tra i 14 allergeni previsti dalla normativa europea. Compaiono nel menu sul telefono e nel PDF da stampare.'],
            ['I clienti devono scaricare un\'app?', 'No, il menu si apre direttamente nel browser del telefono dopo aver scansionato il QR code.'],
            ['Posso vedere un esempio?', 'Sì, nella pagina della demo trovi il link a un menu di esempio e le credenziali per provare il pannello.'],
        ],
    ],

    'gestionale-bandi-contributi' => [
        'title' => 'Software Gestione Bandi e Contributi Pubblici',
        'description' => 'Software per gestire bandi, contributi e agevolazioni: beneficiari, risorse assegnate, piano finanziario e stanziamenti. Demo gratuita e su misura.',
        'h1' => 'Software per la Gestione di Bandi e Contributi',
        'lead' => 'Un sistema di gestione bandi che tiene insieme bandi, beneficiari, piano finanziario e stanziamenti: sai sempre quanto è stato assegnato, quanto è stato speso e quanto resta.',
        'icon' => 'fa-file-contract',
        'color' => 'info',
        'problems' => [
            'Importi assegnati, spesi e residui sono tenuti su fogli Excel diversi e difficili da far tornare.',
            'Le anagrafiche dei beneficiari, con dati fiscali, PEC e codice SDI, sono incomplete o duplicate.',
            'Preparare un riepilogo per un controllo o una rendicontazione richiede giorni.',
        ],
        'features' => [
            ['fa-folder-open', 'Gestione bandi', 'Bandi con codice, importo, date e stato: attivo, sospeso, chiuso.'],
            ['fa-users', 'Beneficiari', 'Anagrafica completa con dati fiscali, PEC e codice SDI.'],
            ['fa-hand-holding-usd', 'Risorse assegnate', 'Importi per beneficiario e per bando, con esportazione in PDF.'],
            ['fa-sitemap', 'Piano finanziario', 'Linee di finanziamento in misure e voci di spesa, con previsto e speso.'],
            ['fa-coins', 'Stanziamenti', 'Stato di ogni stanziamento: richiesto, concesso, in avanzamento, residuo.'],
            ['fa-user-shield', 'Ruoli e permessi', 'Super amministratore, amministratore e utente in sola lettura.'],
        ],
        'sections' => [
            [
                'icon' => 'fa-users-cog',
                'title' => 'Per chi gestisce bandi, contributi e agevolazioni',
                'text' => [
                    'È pensato per enti, consorzi, associazioni di categoria e studi di consulenza in finanza agevolata: chi gestisce uno o più bandi per conto di tanti beneficiari e deve rispondere in ogni momento alla domanda "quanto abbiamo assegnato, quanto è stato speso, quanto resta?".',
                    'Al posto di fogli Excel che non tornano mai, ogni importo è collegato al suo bando, al suo beneficiario e alla sua voce di spesa.',
                ],
            ],
            [
                'icon' => 'fa-route',
                'title' => 'Dal bando al riepilogo: come funziona',
                'text' => 'Il percorso è lo stesso che segui oggi, ma con i dati in un unico posto:',
                'points' => [
                    'Crei il bando con codice, importo, date e stato (attivo, sospeso, chiuso)',
                    'Registri i beneficiari con dati fiscali, PEC e codice SDI, senza doppioni',
                    'Assegni le risorse a ogni beneficiario e le esporti in PDF',
                    'Dividi il piano finanziario in misure e voci di spesa, con previsto e speso',
                    'Segui ogni stanziamento: richiesto, concesso, in avanzamento, residuo',
                ],
                'custom' => 'scadenzario delle tranche e delle rendicontazioni, archivio dei documenti per beneficiario, importazione delle fatture elettroniche sulle voci di spesa.',
            ],
        ],
        'custom' => 'Possiamo aggiungere scadenzari, gestione documentale, collegamento alle fatture elettroniche e report per la rendicontazione nel formato richiesto dall\'ente.',
        'demo' => ['route' => 'demo.bandi', 'label' => 'Prova la demo Bandi'],
        'faqs' => [
            ['È adatto a enti e consorzi?', 'Sì, è pensato per chi gestisce bandi e contributi per conto di più beneficiari e deve tenere traccia di assegnato, speso e residuo.'],
            ['Lo può usare uno studio di finanza agevolata?', 'Sì: ogni cliente diventa un beneficiario con le sue risorse e le sue voci di spesa, così hai sotto controllo tutte le agevolazioni che segui.'],
            ['Posso importare i dati che ho già su Excel?', 'Sì, l\'importazione di bandi e beneficiari da Excel è inclusa nello sviluppo.'],
            ['Posso dare accesso in sola lettura?', 'Sì, il ruolo utente consulta i dati senza poterli modificare.'],
            ['Quanto costa?', 'Lo sviluppo è a prezzo fisso, a partire da €2.900 con consegna in 2 settimane. L\'hosting nel cloud è un canone mensile separato.'],
        ],
    ],

    'gestionale-richieste-clienti' => [
        'title' => 'Gestionale Ticket e Richieste Clienti con Ore Lavorate',
        'description' => 'Gestionale per richieste e ticket dei clienti: workflow, team, ore lavorate, chat interna e fatturazione. Demo gratuita e sviluppo su misura.',
        'h1' => 'Gestionale per Richieste, Ticket e Ore Lavorate',
        'lead' => 'Ogni richiesta dei clienti diventa un ticket con stato, responsabile, ore lavorate e fattura: niente più email perse e ore non fatturate.',
        'icon' => 'fa-tasks',
        'color' => 'success',
        'problems' => [
            'Le richieste dei clienti arrivano da email, telefono e chat e qualcuna si perde.',
            'Non sai chi sta lavorando a cosa né a che punto è ogni richiesta.',
            'Le ore lavorate non vengono registrate e a fine mese una parte del lavoro non viene fatturata.',
        ],
        'features' => [
            ['fa-inbox', 'Gestione richieste', 'Crei e gestisci richieste di intervento, nuove funzioni e progetti.'],
            ['fa-stream', 'Workflow completo', 'Stato di ogni richiesta, da "in corso" a "completato", con storico.'],
            ['fa-user-check', 'Assegnazione al team', 'Assegni le richieste e controlli il carico di lavoro di ciascuno.'],
            ['fa-stopwatch', 'Ore lavorate', 'Registri le ore su ogni richiesta con calcolo automatico dei costi.'],
            ['fa-comments', 'Chat interna', 'Conversazione per ogni richiesta, con notifiche e allegati.'],
            ['fa-file-invoice-dollar', 'Fatturazione', 'Fatture generate dalle richieste completate, con integrazione Fattura24.'],
        ],
        'custom' => 'Lo usiamo noi stessi ogni giorno per gestire i clienti: le richieste dal nostro sito arrivano qui in automatico. Possiamo adattarlo a studi, agenzie e assistenza tecnica.',
        'demo' => ['route' => 'demo.task', 'label' => 'Prova la demo Richieste'],
        'faqs' => [
            ['Le richieste possono arrivare in automatico dal sito?', 'Sì, il modulo del sito può creare la richiesta direttamente nel gestionale, come facciamo noi.'],
            ['Funziona per un team piccolo?', 'Sì, è utile già da due o tre persone che lavorano sugli stessi clienti.'],
            ['Quanto costa?', 'Lo sviluppo è a prezzo fisso, a partire da €2.900 con consegna in 2 settimane. L\'hosting nel cloud è un canone mensile separato.'],
        ],
    ],

    'elimina-code-digitale' => [
        'title' => 'Elimina Code Digitale Gratuito con QR Code',
        'description' => 'Elimina code digitale gratuito con QR code per farmacie, uffici, studi medici e negozi: i clienti prendono il numero dal telefono e ricevono una notifica.',
        'h1' => 'Elimina Code Digitale Gratuito',
        'lead' => 'I clienti scansionano un QR code, prendono il numero dal telefono e ricevono una notifica quando tocca a loro. Niente rotoli di biglietti, niente sala d\'attesa affollata. Gratis.',
        'icon' => 'fa-ticket-alt',
        'color' => 'primary',
        'free' => true,
        'problems' => [
            'La sala d\'attesa si riempie e i clienti non sanno quanto dovranno aspettare.',
            'I distributori di biglietti costano, si rompono e vanno riforniti.',
            'Chi aspetta non può allontanarsi senza perdere il turno.',
        ],
        'features' => [
            ['fa-qrcode', 'QR code automatico', 'Generi e stampi il QR code da esporre all\'ingresso.'],
            ['fa-ticket-alt', 'Numero dal telefono', 'Il cliente scansiona e riceve il suo numero, senza app da scaricare.'],
            ['fa-clock', 'Tempo di attesa stimato', 'Il cliente vede la sua posizione e quanto manca al suo turno.'],
            ['fa-bell', 'Notifiche', 'Avviso sul telefono quando è quasi il suo turno: può aspettare fuori.'],
            ['fa-layer-group', 'Più code', 'Code separate per servizi diversi della stessa attività.'],
            ['fa-sliders-h', 'Pannello esercente', 'Avanzi la coda con un clic, metti in pausa e consulti le statistiche.'],
        ],
        'custom' => 'Il servizio base è gratuito per sempre. Con i piani a pagamento hai app e colori con il tuo marchio, un indirizzo dedicato e, nel piano Enterprise, il tuo dominio, notifiche promozionali, sondaggio di soddisfazione e statistiche avanzate.',
        'external' => ['url' => 'https://www.elimina-code-digitale.com/business/register', 'label' => 'Attiva gratis Elimina Code'],
        'faqs' => [
            ['È davvero gratuito?', 'Sì, la gestione delle code è gratuita, senza scadenza. Sono a pagamento solo le funzioni extra, come il marchio personalizzato e il dominio dedicato.'],
            ['Per quali attività è adatto?', 'Farmacie, uffici, studi medici, parrucchieri, negozi, sportelli: ovunque i clienti aspettano il proprio turno.'],
            ['I clienti devono installare un\'app?', 'No, basta scansionare il QR code con la fotocamera. Chi vuole può installarlo come app per prendere il numero anche da casa.'],
            ['Serve un hardware dedicato?', 'No, basta un QR code stampato e un telefono, un tablet o un PC per chi gestisce la coda.'],
        ],
    ],

];
