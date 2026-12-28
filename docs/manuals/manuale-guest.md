# Manuale guest (non loggato) — TwentyOne (Tema, tier T)

> **Stato evidenze:** pacchetto locale G2, nessuna app reale aperta in
> questa lane. **[DA VERIFICARE]** = da provare su census del repo + app
> seed running prima di affermarlo. Guest = visitatore **non loggato**:
> pagina separata dal manuale utente (loggato) per regola ruolo+guest.
> Nessuna funzione e' dichiarata esistente: superficie non trovata dal
> census = **ASSENTE motivata** (cosa cercato, dove, esito), mai
> sostituita da prototipo/mockup. Screenshot reali: **0** finora.

- **Pubblico:** guest non loggato — stato: **front guest col tema attivo atteso** [DA VERIFICARE]
- **Prova richiesta:** route/pagine pubbliche servite senza login nel
  census (route, pagine Folio/Volt, policy/guest middleware, seeder);
  esito negativo registrato file:line o grep vuoto.
- **Ambito condizionale [DA VERIFICARE]:** home e pagina tipo come le vede chi non e' loggato; area utente/panel negata o redirect senza leak.
- **Screenshot guest attesi:** TW-01, TW-02, TW-03, TW-04 (vedi [checklist](checklist-screenshot.md));
  route reali mai inventate, tema attivo registrato per i temi.
- **Cap/regola:** docs prima censiti API 2026-12-27: 100 .md ricorsivi, 14 sottocartelle dirette, manuals .md 0 (esiste docs/manuale-uso-front-office.pdf, da censire/fondere, non conta nel cap .md); dopo mappa lossless: 88 .md + 7 manuals = 95/100, sottocartelle dirette 4/10 (adr, contracts, manuals, wiki).

## Capitoli condizionali (confermare o cancellare col census)

1. Se il census prova superficie guest: compiti reali con etichette UI
   esatte, passi numerati, risultato atteso, errori e rimedio provati.
2. Negativi obbligatori: contenuto/area riservata non raggiungibile da
   guest (403/404/redirect login senza leak), ID altrui negato.
3. Se nessuna superficie guest: questa pagina resta **ASSENTE motivata**
   in poche righe con evidenza census; non si inventa un percorso guest.

## Chiusura pagina

- [ ] Ogni [DA VERIFICARE] rimosso solo con evidenza census o screenshot
      app reale in [manifest](screenshots/README.md).
- [ ] 0 link relativi rotti; docs <=100 .md ricorsivi e <=10 sottocartelle
      dirette dopo il landing (guard registrato prima dello snapshot).
