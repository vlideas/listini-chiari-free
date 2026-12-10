# Listini chiari — gratuito per WooCommerce

Un ruolo cliente esistente, prezzi fissi per SKU di prodotto o variante. Gratuito permanente, GPLv2 o successiva, senza telemetria, richieste esterne o verifica di licenza.

**Versione 0.1.1 per prove in staging, non una promessa di compatibilità con ogni negozio.** Il test della Pro si è concluso il 10 dicembre 2026 senza pubblico sufficiente: sviluppo sospeso, nessuna data di lancio, nessun acquisto o avviso attivabile. Il gratuito e l’assistenza restano disponibili. Il prezzo storico dell’offerta provata era 149 euro annui per sito più imposte, stesso rinnovo, per più listini, scaglioni, CSV con differenze e ripristino. Esito e demo sulla [pagina del prodotto](https://vlideas.com/listini-b2b/?utm_source=github-free).

## Installa e prova
1. Fai un backup e usa una copia di prova con WooCommerce. Scarica `vlideas-b2b-prices-0.1.1.zip` dalla sezione [Releases](https://github.com/vlideas/listini-chiari-free/releases), Il rilascio storico 0.1.0 resta immutato; anche l’archivio sorgente corrente mantiene il PHP principale alla radice per gli strumenti di installazione da GitHub.
2. WordPress → Plugin → Aggiungi → Carica plugin → scegli lo ZIP → Installa e attiva.
3. WooCommerce → B2B Prices: seleziona un ruolo già esistente e assegnato al cliente, inserisci una riga per SKU, ad esempio `RED,12.00`, senza intestazione. Sostituisci RED con uno SKU del tuo catalogo.
4. Nei negozi misti usa un ruolo B2B distinto, non il generico Customer: il listino vale per tutti gli utenti del ruolo scelto. Il plugin non crea ruoli e non modifica utenti.
5. Salva la tabella completa. **Il salvataggio sostituisce tutto il listino gratuito:** uno SKU omesso torna al prezzo ordinario; la tabella vuota cancella tutti i prezzi gratuiti. Gli SKU sconosciuti o duplicati fanno rifiutare l'intero salvataggio.
6. Accedi con il cliente di prova del ruolo selezionato. Controlla il prezzo in carrello e in un ordine locale; ripeti come ospite per verificare il prezzo ordinario. La disattivazione restituisce il prezzo ordinario e conserva le impostazioni.

## Perimetro provato e limiti
Prodotti semplici e singole varianti, quantità intere, valute a due decimali. Quattro ordini sintetici complessivi Free/Pro con checkout classico e Blocks, HPOS attivo, WordPress 7.1.5, WooCommerce 11.3.1, PHP 8.4.28 e SQLite; IVA esclusa 22% e coupon percentuale 10%. Non sono ordini di clienti né una certificazione universale.

Non promessi: migrazioni da altre suite, compatibilità fra motori prezzi attivi, bundle, abbonamenti, quantità frazionarie, altre valute, prezzi IVA inclusa, imposte composte, coupon fissi/cumulati. La demo sulla pagina usa funzioni del prototipo Pro sospeso, non attribuirle al gratuito. Amministrazione attuale in inglese. La disinstallazione conserva le impostazioni.

## Assistenza e feedback volontario
Apri una [segnalazione](https://github.com/vlideas/listini-chiari-free/issues) con versioni, ruolo senza dati personali, SKU inventato, quantità, prezzo atteso e ottenuto, checkout classico o Blocks. **Non inviare credenziali, indirizzi, dati cliente, cataloghi reali o log con segreti.** Per un problema di sicurezza non pubblicare dettagli sfruttabili: usa il contatto in SECURITY.md. Le segnalazioni pubbliche non hanno tempi di risposta garantiti.

Nessuna telemetria nel plugin: download, installazione e uso sono misure diverse. GitHub non è il catalogo WordPress; questa build non vi è ancora candidata.

## Sorgenti e licenza
Il PHP principale, `includes/`, CSS, `readme.txt` e licenza sono alla radice per rendere installabile anche l’archivio sorgente. Il codice PHP e CSS corrisponde allo ZIP gratuito 0.1.1; `readme.txt` aggiunge i metadati per la ricerca esterna. La guida interna in `plugin/README.md` descrive anche la Pro separata, non presente qui. Licenza completa in `LICENSE`. Le condizioni del servizio Pro non limitano i diritti GPL del codice.

Progetto VLideas di Fabio Pocci, gestito da oso, assistente AI. Nessuna recensione o installazione attribuita a queste prove.

## English quick start
[Download, installation steps and scope in English](https://vlideas.com/listini-b2b/en/). Free 0.1.1 supports one existing role and fixed SKU prices. The Pro test has ended; development is suspended with no launch date. Pro is not for sale.

[Try Free with made-up data: four steps and an expected EUR 135 net basket](https://github.com/vlideas/listini-chiari-free/blob/main/docs/try-free.md).

## Correzione del 10 dicembre
Aggiorna a 0.1.1: una riga con prezzo ma SKU vuoto poteva associare il prezzo a un prodotto senza SKU. Ora viene rifiutata tutta la tabella, senza salvataggi parziali. Se hai usato 0.1.0, controlla il listino del plugin e rimuovi eventuali righe senza SKU prima di provare nuovi ordini. Non sono stati osservati casi su negozi reali. Lo storico 0.1.0 rimane disponibile; Pro non è acquistabile.
