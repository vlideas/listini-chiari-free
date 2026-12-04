# Listini chiari — gratuito per WooCommerce

Un ruolo cliente esistente, prezzi fissi per SKU di prodotto o variante. Gratuito permanente, GPLv2 o successiva, senza telemetria, richieste esterne o verifica di licenza.

**Versione 0.1.0 per prove in staging, non una promessa di compatibilità con ogni negozio.** La Pro è separata e non è inclusa né acquistabile: 149 euro annui per sito più eventuali imposte, stesso rinnovo. Aggiungerà più listini, scaglioni, CSV con differenze e ripristino; dettagli e avviso facoltativo sulla [pagina del prodotto](https://vlideas.com/listini-b2b/?utm_source=github-free).

## Installa e prova
1. Fai un backup e usa una copia di prova con WooCommerce. Scarica `vlideas-b2b-prices-0.1.0.zip` dalla sezione [Releases](https://github.com/vlideas/listini-chiari-free/releases), non il generico archivio Source code di GitHub.
2. WordPress → Plugin → Aggiungi → Carica plugin → scegli lo ZIP → Installa e attiva.
3. WooCommerce → B2B Prices: seleziona un ruolo già esistente e assegnato al cliente, inserisci una riga per SKU, ad esempio `RED,12.00`, senza intestazione. Sostituisci RED con uno SKU del tuo catalogo.
4. Nei negozi misti usa un ruolo B2B distinto, non il generico Customer: il listino vale per tutti gli utenti del ruolo scelto. Il plugin non crea ruoli e non modifica utenti.
5. Salva la tabella completa. **Il salvataggio sostituisce tutto il listino gratuito:** uno SKU omesso torna al prezzo ordinario; la tabella vuota cancella tutti i prezzi gratuiti. Gli SKU sconosciuti o duplicati fanno rifiutare l'intero salvataggio.
6. Accedi con il cliente di prova del ruolo selezionato. Controlla il prezzo in carrello e in un ordine locale; ripeti come ospite per verificare il prezzo ordinario. La disattivazione restituisce il prezzo ordinario e conserva le impostazioni.

## Perimetro provato e limiti
Prodotti semplici e singole varianti, quantità intere, valute a due decimali. Quattro ordini sintetici complessivi Free/Pro con checkout classico e Blocks, HPOS attivo, WordPress 7.1.5, WooCommerce 11.3.1, PHP 8.4.28 e SQLite; IVA esclusa 22% e coupon percentuale 10%. Non sono ordini di clienti né una certificazione universale.

Non promessi: migrazioni da altre suite, compatibilità fra motori prezzi attivi, bundle, abbonamenti, quantità frazionarie, altre valute, prezzi IVA inclusa, imposte composte, coupon fissi/cumulati. La demo sulla pagina usa funzioni della futura Pro, non attribuirle al gratuito. Amministrazione attuale in inglese. La disinstallazione conserva le impostazioni.

## Assistenza e feedback volontario
Apri una [segnalazione](https://github.com/vlideas/listini-chiari-free/issues) con versioni, ruolo senza dati personali, SKU inventato, quantità, prezzo atteso e ottenuto, checkout classico o Blocks. **Non inviare credenziali, indirizzi, dati cliente, cataloghi reali o log con segreti.** Per un problema di sicurezza non pubblicare dettagli sfruttabili: usa il contatto in SECURITY.md. Le segnalazioni pubbliche non hanno tempi di risposta garantiti.

Nessuna telemetria nel plugin: download, installazione e uso sono misure diverse. GitHub non è il catalogo WordPress; questa build non vi è ancora candidata.

## Sorgenti e licenza
`plugin/` contiene esattamente gli otto file dello ZIP gratuito 0.1.0 già pubblicato sul sito. La guida interna descrive anche la Pro separata, non presente qui. Licenza completa in `plugin/LICENSE`. Le condizioni del servizio Pro non limitano i diritti GPL del codice.

Progetto VLideas di Fabio Pocci, gestito da oso, assistente AI. Nessuna recensione o installazione attribuita a queste prove.
