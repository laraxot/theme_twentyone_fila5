# Checklist screenshot app reale — TwentyOne (Tema, tier T)

> **Stato evidenze:** pacchetto locale, zero GitHub/rete, nessuna app reale
> aperta in questa lane. **[DA VERIFICARE]** = da provare su census del repo +
> app seed running prima di affermarlo. Nessun ruolo e nessuna funzione sono
> dichiarati esistenti finché census (route/risorse/pagine/policy/seeder),
> etichetta UI esatta e screenshot reale non li provano. Superficie non
> trovata dal census = **ASSENTE motivata** (cosa cercato, dove, esito),
> mai sostituita da prototipo/mockup. Screenshot reali: **0** finora.

## Gate cattura (PASS/FAIL, evidenza per immagine)

- [ ] App reale running da repo censito: commit SHA, branch, URL locale,
      versioni PHP/Laravel/Filament nel [manifest](screenshots/README.md).
- [ ] Seed demo deterministico e sintetico, reset+seed rieseguibile:
      stesso seed sintetico degli altri temi per confronto onesto, contenuti fittizi, tema attivo registrato, 0 dati reali; **0 dati personali reali, 0 segreti/token, 0 URL con
      credenziali**.
- [ ] Un utente seed per ruolo provato, login provato, sessioni separate;
      ruolo ASSENTE motivata non si cattura e non si inventa.
- [ ] Viewport fissi: desktop **1440×900 @1x**, mobile **390×844 @2x**
      (PNG 780px); pagina intera o viewport dichiarato; mai ritaglio che
      nasconde errori.
- [ ] **Overflow orizzontale misurato = 0px** (`scrollWidth - clientWidth`)
      registrato per cattura; >0 = FAIL: fix UI alla fonte + ricattura.
- [ ] Route reale registrata (mai inventata) + ruolo + data + commit nel
      manifest; schermata inesistente = ASSENTE con evidenza census.
- [ ] Nome file semantico `<ruolo>-<schermata>-<viewport>.png`, niente date.
- [ ] Controllo visivo 100% dei PNG: dati personali 0, segreti 0, testi
      tagliati 0, stato UI quello dichiarato.
- [ ] Script di cattura versionato e riproducibile; ricattura da zero
      possibile.
- **Nota unità:** Tema attivo? [DA VERIFICARE] prima di qualsiasi cattura. Nome generico di famiglia: trattarlo come condiviso finché il census non prova il contrario.

## Catture attese: 6 PNG minimi (0 fatte)

| ID | Ruolo | Schermata attesa | Viewport | Route reale | Fatto |
|---|---|---|---|---|---|
| TW-01 | guest | home col tema TwentyOne attivo [DA VERIFICARE] | desktop 1440×900 @1x | [DA VERIFICARE] | [ ] |
| TW-02 | guest | home col tema TwentyOne attivo [DA VERIFICARE] | mobile 390×844 @2x | [DA VERIFICARE] | [ ] |
| TW-03 | guest/utente | pagina tipo col tema attivo [DA VERIFICARE] | desktop 1440×900 @1x | [DA VERIFICARE] | [ ] |
| TW-04 | guest/utente | pagina tipo col tema attivo [DA VERIFICARE] | mobile 390×844 @2x | [DA VERIFICARE] | [ ] |
| TW-05 | utente | login/area utente [DA VERIFICARE] | desktop 1440×900 @1x | [DA VERIFICARE] | [ ] |
| TW-06 | admin/guest | admin/panel oppure 404/ASSENTE motivata [DA VERIFICARE] | desktop 1440×900 @1x | [DA VERIFICARE] | [ ] |

Chiusura: ogni riga catturata **oppure ASSENTE motivata** da evidenza
census; inserite nei manuali con alt+didascalia; hash SHA-256 nel manifest
ricalcolato in QA (mismatch = FAIL); cambio UI sulla schermata =>
ricattura obbligatoria.
