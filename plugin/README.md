# VLideas B2B Prices — Free 0.1.1 e guida alla Pro separata

Due plugin installabili separatamente. Il gratuito funziona da solo; Pro richiede gratuito e WooCommerce. Nessuna scadenza tecnica, chiamata di licenza, telemetria, servizio remoto o pagamento integrato.

## Installazione e utilizzo
1. Fai un backup e lavora in una copia staging, non direttamente nel negozio. Installa e attiva WooCommerce.
2. In WordPress: Plugin → Aggiungi → Carica plugin → `vlideas-b2b-prices.zip`, attiva.
3. WooCommerce → B2B Prices. Seleziona un ruolo esistente, incolla righe `SKU,12.00` senza intestazione, salva. Si può usare il ruolo Customer solo su un negozio interamente B2B: altrimenti il listino si applicherebbe anche ai clienti ordinari. Per un misto serve già un ruolo B2B distinto, assegnato con il sistema di gestione ruoli del sito. WordPress di base non offre un pulsante per creare ruoli: non presumere di poterlo fare in questa schermata. Non disattivare una suite esistente senza conservare ruoli e associazioni e senza verificare se gestiva anche prezzi o visibilità. Il plugin non crea ruoli né modifica utenti. Tabella vuota cancella tutti i prezzi gratuiti; omissione di un SKU lo riporta al retail. Prezzo zero consentito.
4. Per Pro carica e attiva separatamente `vlideas-b2b-prices-pro.zip`. WooCommerce → B2B Prices Pro. Intestazione obbligatoria `role,sku,min_qty,price`; i nomi ruolo sono gli slug WordPress esistenti, SKU esatto semplice o variante (non padre variabile).
5. Ogni SKU necessita di base quantità 1 prima o nello stesso CSV degli scaglioni. Righe omesse in Pro mantengono lo stato. Scegli esplicitamente **keep** o **delete** per le celle prezzo vuote; una base eliminata rimuove anche tutti gli scaglioni del relativo ruolo/SKU. Non combinare cancellazione base e modifica scaglioni.
6. Anteprima mostra le differenze prima/dopo per ruolo e ID prodotto; conferma applica il piano dal server. Non affidarsi al solo riepilogo: controllare cliente, variante e quantità con “Explain saved price”, poi un carrello e ordine di prova. Il token anteprima dura 15 minuti; una revisione modificata nel frattempo è respinta.
7. Ogni modifica Pro salva la configurazione precedente; “Restore revision” ripristina base, scaglioni e associazioni ruolo→articolo Pro, non i prezzi retail. Conservate le ultime 20 modifiche; anche il ripristino crea uno snapshot.

Il gratuito e Pro sono pacchetti distinti. A parità di ruolo la tabella Pro prevale interamente sulla gratuita, senza fusione implicita dei prodotti. Se si disattiva Pro torna la configurazione gratuita; disattivare entrambi restituisce i prezzi retail. Nessun dato del catalogo viene riscritto. Le impostazioni rimangono nel database alla disattivazione/disinstallazione: non cancellare senza backup.

## Regola prezzo e perimetro reale
- Catalogo: prezzo unitario quantità 1. Carrello: somma delle quantità dello **stesso ID articolo** anche su righe separate; mai somma tra varianti differenti. Non eredità dal padre.
- Un solo ruolo listino corrispondente per utente. Se più ruoli dell'utente corrispondono, fallback retail esplicito, non priorità silenziosa. Stesso comportamento per ospiti, SKU non configurati, quantità non intere o valuta diversa da due decimali.
- Prezzi nella stessa base fiscale dei prezzi del catalogo Woo. Non esenzione IVA. Woo continua ad applicare tasse/coupon/spedizione. Quattro ordini browser HPOS hanno verificato IVA esclusa al 22% e coupon percentuale singolo al 10%, Free e Pro su classico e Blocks; non promessa di totale lordo uguale al netto o supporto a tasse incluse/composte/esenzioni e coupon fissi/cumulati. Spedizione non provata.
- Spiegazione nel carrello e metadato sulle righe ordine. Quattro flussi browser fino a Order received verificati il 4 dicembre: Free e Pro, classico e Blocks/Store API, HPOS attivo. Ordini sintetici con COD locale; nessun pagamento remoto o ordine cliente reale. Totali Pro 137,25 e Free 148,23 dopo sconto e IVA nel caso documentato. Versioni: WordPress 7.1.5, WooCommerce 11.3.1, PHP 8.4.28/SQLite. Prove e limiti in evidence/checkout-verification.md; storage tradizionale verificato soltanto via API, non ripetuto nel browser.
- Supportati prodotti semplici e varianti, quantità intere da 1 a 1.000.000, massimo prezzo 10.000.000,00. CSV incollato (non upload), massimo 1 MB / 5.000 righe. Anteprima e ripristino riguardano il plugin, non importazioni dei concorrenti.
- Ruoli e utenti si creano/assegnano tramite gli strumenti del sito, non questo plugin. Snapshot non contiene appartenenze utenti, impostazioni gratuite, catalogo, coupon o tasse; vecchi ordini non vengono modificati. Niente migrazione automatica da Tiered/B2BKing.
- Nessuna compatibilità dichiarata con altri motori prezzi, multi-valuta, bundle, subscriptions, quantità frazionarie, object cache distribuita o import concorrenti. Usare staging prima di un negozio reale.
- Scritture Pro serializzate con lock option e controllo revisione. Crash durante la scrittura può lasciare il lock: non è implementato un recupero automatico e non si deve cancellarlo se un processo di import è attivo. È un limite operativo, non un ripristino database completo.
- UI amministrativa con tabelle leggibili e CSS responsivo; prima revisione completata, 50/60, 15 misure senza overflow a 1440/390/320. Corretti pulsanti Restore e persistenza dei valori della spiegazione. Messaggi attuali in inglese. Nessuna pubblicazione WordPress.org da questa build. Il gratuito 0.1.1 corregge il rifiuto degli SKU vuoti; la Pro resta separata e non acquistabile. Il pacchetto 0.1.0 rimane nello storico, non è la versione consigliata.

## Sviluppo e prove ripetibili (solo checkout sorgente)
Dalla root workspace:
```sh
PHP=/home/openclaw/.openclaw/tmp/moodle-runtime-22/php
$PHP projects/b2b-price-lists/tests/engine.php
$PHP projects/b2b-price-lists/tests/csv.php
python3 projects/b2b-price-lists/tests/build.py --candidate
```
Il build con `--candidate` crea soltanto `plugin/dist/candidates/vlideas-b2b-prices-0.1.1.zip`. I due ZIP `plugin/dist/*.zip` e lo ZIP pubblico `site/download/vlideas-b2b-prices-0.1.0.zip` restano congelati; il build senza argomenti rifiuta di sovrascriverli con sorgenti di versione diversa. Il candidato contiene solo Free, non Pro.

Il runner esteso `tests/run-runtime.sh` ora consuma il candidato Free e la Pro 0.1.0 congelata, senza sovrascrivere le release; se in futuro si cambia il sorgente Pro occorre confezionare anche quella versione separatamente. Avvia WordPress SQLite/WASM con un download WooCommerce: non è stato eseguito per questo cambiamento informativo. Le prove precedenti restano storiche. Per il controllo leggero con WordPress già presente, estrai il candidato in una cartella temporanea, rendi WooCommerce disponibile nella stessa cartella plugin e usa `B2B_WP_ROOT`, `B2B_PLUGIN_DIR` e `B2B_EXPECT_VERSION=0.1.1` con `tests/pro-link.php`. Non scarica o avvia server; legge soltanto fixture esistenti, senza salvare listini o ordini.

## Percorso Free → informazioni Pro
Il candidato 0.1.1 aggiunge Plugin URI, readme e un unico collegamento testuale **dopo il modulo di salvataggio** in WooCommerce → B2B Prices. Destinazione: https://vlideas.com/listini-b2b/#prezzo, confronto pubblico già esistente. Nessun popup, banner globale, redirect di attivazione, widget, installatore Pro o link nel negozio. Il link non invia ruolo, SKU, email o identificatori di negozio, né aggiunge parametri di attribuzione. Nessuna chiamata esterna dal plugin; il browser apre la pagina esterna soltanto su clic volontario. Quella pagina usa il proprio contatore; il modulo di interesse Pro è chiuso dopo la conclusione del test del 10 dicembre 2026. Visitarla non è telemetria del plugin né requisito per usarlo.

Il test Pro si è concluso il 10 dicembre 2026: sviluppo sospeso, nessuna data di lancio, nessun acquisto o avviso attivabile. Prezzo storico dell’offerta provata: 149 €/anno per sito più imposte, stesso rinnovo; nessun checkout live o download Pro nel candidato. Il gratuito permanente continua a funzionare interamente e senza account. La release 0.1.0 già pubblica non contiene ancora questo percorso: non sostituirla sotto lo stesso numero.

## Offerta, non checkout
La proposta storica Pro prevedeva 149 €/anno per sito, rinnovo 149 €, dodici mesi di aggiornamenti/supporto e uso permanente della versione acquistata, non manutenzione illimitata né compatibilità futura garantita. Non è un’offerta attiva: sviluppo sospeso e nessuna licenza venduta.

## Licenza del codice e copertura del servizio
Codice Free e Pro sotto GNU GPL versione 2 o successiva; testo integrale incluso in LICENSE in entrambi i pacchetti. I 149 euro annui coprono fornitura, aggiornamenti e assistenza per un sito, non un divieto di usare, modificare o ridistribuire il codice nei termini GPL. Il progetto sospeso prevedeva una credenziale per l'accesso al servizio di download, non per spegnere il codice già installato; non è una promessa di lancio. Le condizioni del vecchio kit matrimonio non si applicano a questo plugin.

## Manutenzione 0.1.1
Rifiutati esplicitamente gli SKU vuoti o composti da soli spazi prima della ricerca nel catalogo. WooCommerce può associare una ricerca vuota a un prodotto privo di SKU: una riga come `,1.00` non deve assegnargli un prezzo. L’intero salvataggio viene rifiutato, anche dopo righe valide. Lo SKU letterale `0` resta valido e la tabella completamente vuota continua a cancellare i prezzi del plugin. Nessuna evidenza di negozi reali interessati.
