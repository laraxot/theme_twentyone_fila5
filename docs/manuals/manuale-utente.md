# Manuale utente — TwentyOne (Tema, tier T)

> **Stato evidenze:** pacchetto locale, zero GitHub/rete, nessuna app reale
> aperta in questa lane. **[DA VERIFICARE]** = da provare su census del repo +
> app seed running prima di affermarlo. Nessun ruolo e nessuna funzione sono
> dichiarati esistenti finché census (route/risorse/pagine/policy/seeder),
> etichetta UI esatta e screenshot reale non li provano. Superficie non
> trovata dal census = **ASSENTE motivata** (cosa cercato, dove, esito),
> mai sostituita da prototipo/mockup. Screenshot reali: **0** finora.

- **Pubblico:** utente — stato ruolo: **guest/utente front atteso** [DA VERIFICARE]
- **Prova richiesta per il ruolo:** pagine Folio/Volt servite col tema attivo; tema attivo o no da provare prima di ogni cattura.
- **Ambito atteso dal nome/confine [DA VERIFICARE]:** front guest/utente, admin/panel se presente, superadmin attivazione/token/override/build.
- **Mount noto:** `laravel/Themes/TwentyOne` (composizione locale; repo di destinazione
  da riverificare al landing, mai dedotto dal nome).
- **Lotto:** M-7 · **Screenshot minimi unità:** 6
  (vedi [checklist](checklist-screenshot.md))
- **Nota unità:** Tema attivo? [DA VERIFICARE] prima di qualsiasi cattura. Nome generico di famiglia: trattarlo come condiviso finché il census non prova il contrario.

Guest non loggato: pagina separata [manuale-guest.md](manuale-guest.md); qui solo utente loggato.

## Census prima dei capitoli

Termini/superfici da cercare nel repo dell'unità (ricerca, non affermazione
che esistano): theme.json/config attivazione, pagine Folio/Volt e layout, asset/build (vite/package), token CSS, override viste, residui Http/Controllers (segnalati nel census locale temi: da riverificare file per file), lang del tema. Registrare file:line per ogni superficie
trovata e l'esito negativo per quelle cercate e assenti. Vince il census:
capitolo senza superficie provata si cancella o diventa ASSENTE motivata.

## Capitoli condizionali (da confermare o cancellare col census)

1. Prerequisito: provare se TwentyOne è il tema attivo; se non lo e', attivazione temporanea sullo stesso seed oppure ASSENTE motivata con errore esatto e Verificato cappato.
2. Se attivo/provato: home e pagina tipo come le vede guest, navigazione principale con etichette esatte, comportamento mobile.
3. Se esiste area utente/login servita dal tema: accesso e prima schermata, senza documentare procedure di User (linkare User).
4. Accessibilita' osservabile: focus visibile, contrasto, overflow orizzontale misurato = 0px per cattura; difetto = fix alla fonte + ricattura.

## Struttura obbligatoria di ogni compito (compilare da app reale)

Per ogni compito confermato dal census, in quest'ordine; finché un campo
manca resta **[DA VERIFICARE]** e il compito non conta in Verificato:

1. **Obiettivo** in una riga, con le parole dell'utente (glossario semplice).
2. **Prerequisiti:** ruolo provato, permessi, dati seed necessari.
3. **Route reale:** [DA VERIFICARE: mai dedotta; da census route/Folio/Filament]
4. **Passi numerati** con **etichette UI esatte** lette sulla schermata reale
   (traduzioni reali; enum con label tradotte, mai valori grezzi).
5. **Risultato atteso** osservabile (stato, messaggio tradotto, record creato).
6. **Errori noti e rimedio:** validazione, permesso negato, link scaduto,
   conflitto, provati su app.
7. **Screenshot:** ID [checklist](checklist-screenshot.md) + alt text
   (>=20 caratteri, ruolo+schermata+stato) + didascalia (ruolo, route,
   viewport, data, «dati demo sintetici»).

## Permessi negativi da provare

- [ ] Guest su area utente/panel: negato o redirect a login senza leak, registrato in checklist/manifest.
- [ ] Tema non attivo: nessuna cattura presentata come TwentyOne; manifest dichiara sempre il tema attivo reale.
- [ ] Overflow orizzontale > 0px o testi tagliati: FAIL, fix + ricattura, mai ritaglio che nasconde l'errore.
- [ ] Ruolo senza permesso: superficie non visibile **e** route diretta
      negata (403/404 senza leak di dati altrui).
- [ ] ID di altro utente/tenant, se applicabile: negato senza leak
      [DA VERIFICARE se applicabile].

## Confini brick (linkare, non copiare)

Componenti UI condivisi in **UI**, contenuti in **Cms**/**Blog**, identità in **User**; tema dedicato Techplanner è **Elephas** (ADR-014): TwentyOne è tema di famiglia generica, niente brand Sottana/Techplanner da documentare o introdurre qui senza decisione esplicita. Altri temi (Barthelemy/Meetup/Sixteen/Two/Zero): manuali propri, mai screenshot di un tema spacciati per un altro.

## Chiusura pagina

- [ ] Ogni [DA VERIFICARE] rimosso solo con evidenza (file:line census o
      screenshot app reale in [manifest](screenshots/README.md)).
- [ ] Ruolo senza superficie reale: questa pagina diventa **ASSENTE
      motivata** in poche righe (cosa cercato, dove, esito).
- [ ] 0 link relativi rotti; cap docs unità <=100 `.md` ricorsivi dopo il
      landing (conteggio registrato prima dello snapshot).
