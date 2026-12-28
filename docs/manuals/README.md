# Manuali — TwentyOne (Tema, tier T)

> **Stato evidenze:** pacchetto locale, zero GitHub/rete, nessuna app reale
> aperta in questa lane. **[DA VERIFICARE]** = da provare su census del repo +
> app seed running prima di affermarlo. Nessun ruolo e nessuna funzione sono
> dichiarati esistenti finché census (route/risorse/pagine/policy/seeder),
> etichetta UI esatta e screenshot reale non li provano. Superficie non
> trovata dal census = **ASSENTE motivata** (cosa cercato, dove, esito),
> mai sostituita da prototipo/mockup. Screenshot reali: **0** finora.

- **Responsabilita' attesa:** Front office e asset del tema TwentyOne (responsabilità da nome/confine nel README base locale) [DA VERIFICARE sulle superfici reali].
- **Ambito atteso [DA VERIFICARE]:** front guest/utente, admin/panel se presente, superadmin attivazione/token/override/build.
- **Mount noto:** `laravel/Themes/TwentyOne` · **Lotto:** M-7 ·
  **Pagine:** 7 (ruolo+guest) · **Screenshot app reale minimi:** 6 (fatti: 0)
- **Stato census manuals:** assenti al census locale 2026-12-26 pm
  [DA VERIFICARE di nuovo al landing: mai sovrascrivere manuals esistenti
  piu' ricchi; se esistono, fusione, non affiancamento].
- **Sviluppo di repo:** 0% finché non landato · **Verificato:** 0%
  (screenshot app reale 0/6)
- **Nota unità:** Tema attivo? [DA VERIFICARE] prima di qualsiasi cattura. Nome generico di famiglia: trattarlo come condiviso finché il census non prova il contrario.

| Pagina | Pubblico | Stato |
|---|---|---|
| [Manuale guest](manuale-guest.md) | guest non loggato [DA VERIFICARE] | bozza condizionale |
| [Manuale utente](manuale-utente.md) | guest/utente front atteso [DA VERIFICARE] | bozza condizionale |
| [Manuale admin](manuale-admin.md) | panel se presente [DA VERIFICARE] [DA VERIFICARE] | bozza condizionale |
| [Manuale superadmin](manuale-superadmin.md) | attivazione/token/override/build atteso [DA VERIFICARE] | bozza condizionale |
| [Checklist screenshot](checklist-screenshot.md) | chi cattura su app seed | 6 catture attese, 0 fatte |
| [Manifest screenshot](screenshots/README.md) | tutti | vuoto: nessun PNG app reale |

## Ruoli: solo provati o DA VERIFICARE

Nessun ruolo utente/admin/superadmin è provato per questa unità dalle
evidenze locali: la tabella sopra dichiara l'atteso dal nome/confine.
Il census (route, risorse Filament, pagine Folio/Volt, policy, seeder)
conferma, corregge o dichiara ASSENTE motivata ciascun ruolo.

## Confini brick

Componenti UI condivisi in **UI**, contenuti in **Cms**/**Blog**, identità in **User**; tema dedicato Techplanner è **Elephas** (ADR-014): TwentyOne è tema di famiglia generica, niente brand Sottana/Techplanner da documentare o introdurre qui senza decisione esplicita. Altri temi (Barthelemy/Meetup/Sixteen/Two/Zero): manuali propri, mai screenshot di un tema spacciati per un altro.

## Landing (1 snapshot per repo)

1. Riverificare repo di destinazione, branch e assenza/presenza di
   `docs/manuals/` esistenti; se esistono piu' ricchi, fondere.
2. Contare i `.md` ricorsivi in `docs/` dell'unità: conteggio attuale
   [DA VERIFICARE] + 7 <= 100, altrimenti consolidamento BMAD/second
   brain in `docs/wiki/` prima o nello stesso snapshot, senza perdere
   conoscenza.
3. Un solo snapshot con i 7 file di questo pacchetto; read-back e QA
   link 0 rotti dopo il landing.
4. Screenshot reali in lotto separato o stesso lotto solo da app seed
   running: mai mockup/prototipo come app reale.

Regole: un capitolo = un compito; passi numerati con etichette UI esatte;
ogni immagine con alt + didascalia; segreti/dati personali reali mai nei
manuali o nelle catture.

## Regola G2 (2026-12-27)

Manuals per ruolo **piu' guest non loggato** (7 pagine); `docs/` al
massimo **10 sottocartelle dirette** e **100 `.md` ricorsivi**, guard
prima dello snapshot. docs prima censiti API 2026-12-27: 100 .md ricorsivi, 14 sottocartelle dirette, manuals .md 0 (esiste docs/manuale-uso-front-office.pdf, da censire/fondere, non conta nel cap .md); dopo mappa lossless: 88 .md + 7 manuals = 95/100, sottocartelle dirette 4/10 (adr, contracts, manuals, wiki).
