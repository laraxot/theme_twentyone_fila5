---
title: "Verifica completa del front office (TwentyOne / Predict)"
type: report
tags: [front-office, audit, accessibilita, playwright, axe-core, produzione]
created: 2026-11-12
updated: 2026-11-12
issues: [239]
related:
  - ./build-process.md
  - ./stories/production-readiness.story.md
  - ../../../Modules/Predict/docs/produzione-checklist.md
  - ../../../Modules/Predict/docs/manuale/05-problemi-noti.md
---

# Verifica completa del front office — 12 novembre 2026

Obiettivo: il sito pubblico pronto per la produzione, controllato **da visitatore e da giocatore**,
**in italiano e inglese**, **su computer e telefono**. Issue: [#239](https://github.com/laraxot/base_predict_fila5/issues/239).

## Come si rifà il controllo

Tutto con Playwright (già installato) e axe-core 4.10 (WCAG 2.0/2.1 A e AA):

1. **Giro automatico** a partire da `/it` e `/en`, seguendo tutti i link interni (massimo 4 pagine per
   "forma" di indirizzo, per non visitare tutto il catalogo). Profili: ospite (it, en), telefono
   (iPhone 13), giocatore (computer e telefono, dopo l'accesso).
   Per ogni pagina: stato HTTP, errori JavaScript e della console, richieste fallite, immagini rotte,
   chiavi di traduzione non tradotte, pagina più larga dello schermo, `<title>` e numero di `<h1>`,
   violazioni axe *serious/critical*. Screenshot a pagina intera.
2. **Testo italiano nelle pagine inglesi**: ricerca di parole italiane nel testo visibile.
3. **Viaggi completi nel browser**:
   - nuovo giocatore: registrazione → bonus → scommessa → *Le tue scommesse* → vendita → segui →
     commento → portafoglio → profilo → *I miei dati* → classifica → esci;
   - *password dimenticata* → email (nel log con `MAIL_MAILER=log`) → link → nuova password → dentro;
   - *I miei dati*: cambio di nome e cognome, controllo su utente e profilo del gioco.

## Risultato finale

Circa 170 pagine visitate: tutte **200** (tranne le 404 volute), **nessun errore JavaScript**,
**nessuna violazione axe serious/critical**, titolo specifico e un solo `<h1>` per pagina, nessun
indirizzo con `?lang=`. Restano in italiano nel sito inglese solo i **contenuti** dei mercati
(titoli, regole, commenti scritti in italiano dal gestore).

## Cosa è stato trovato e corretto

| Gravità | Problema | Correzione |
|---|---|---|
| Bloccante | *Password dimenticata* in errore: broker con connessione `liveuser_general` e vista email `lu::…` di un altro progetto | `config/local/predict/auth.php`: connessione `user`, tabella `password_resets`, `throttle` 60 s |
| Bloccante | Nessuna email partiva: mancava `Themes/TwentyOne/resources/mail-layouts/base.html` | Layout email del tema (tabelle, stili in linea, crediti virtuali e 18+ nel piè) |
| Sicurezza | `/it/profile`, `/it/wallet` aperte agli ospiti: `PageSlugMiddleware` non cercava la pagina per gli indirizzi a un segmento | Candidati `{c}.index` e `{c}` nel middleware (modulo Cms) + test |
| Privacy | Il recupero password diceva se un'email era registrata | Stesso messaggio in entrambi i casi |
| Funzione | Le categorie mostravano tutti i mercati: i filtri della tabella non sono registrati nel sito | `PredictTableWidget::$categorySlug` applicato alla query di base + test |
| Funzione | *I miei dati*: nome vuoto, salvataggio in errore (`unique:users` sul database sbagliato) | Nome e cognome, `Rule::unique` sul modello, `UpdatePlayerDetailsAction` (utente + profilo) + test |
| Funzione | `/it/dashboard` in errore 500 (pagina del kit Genesis) | Redirect al profilo, nome di rotta conservato |
| Aspetto | *Nuova password*, *Conferma email*, *Conferma password* in inglese, con un altro logo, pulsante invisibile | Riscritte nello stile del sito, tradotte |
| Lingua | 404 sempre in italiano; home ("Come funziona", categorie), login, piè di pagina in italiano nel sito inglese | Testi nei file lang (it/en) |
| Navigazione | `?lang=it` nei menu; doppioni `/pages/leaderboard`, `/articles`, `/predicts-listing`…; pagine di prova (`crypto_001` in errore, `it/markets/[slug]`) | Link canonici; redirect 301 (`FolioServiceProvider::LEGACY_PATHS`); pagine rinominate `.bak` |
| Accessibilità | Telefono: link della barra in basso e pulsante della lingua senza nome; `autofocus` su ogni campo | `aria-label`/`sr-only`, componente `x-ui.input` corretto |
| Onestà | ₿ (Bitcoin) disegnato nella moneta dei crediti | Stella: i crediti sono virtuali |
| UX | Telefono: nessun pulsante per accedere senza aprire il menu; margini mancanti (mercato, piè di pagina); "centinaia di previsioni" con 13 mercati | Pulsante **Accedi** visibile; contenitore con margini; testo onesto |
| Pulizia | Cache delle viste con marcatori `|---LINE:n---|` (pagina d'errore di debug) | `view:clear`; in produzione `APP_DEBUG=false` |
| Pulizia | 27 build CSS/JS vecchie in `public/assets` | Rinominate `.bak` (resta solo quella del manifest) |

## Restano (fuori dal codice o da decidere)

- **Dati dimostrativi**: mercati come *Juventus Serie A 2024-25* ancora aperti o *Argentina Mondiali 2022*:
  in produzione non vanno caricati i seeder dimostrativi (checklist).
- **Titoli dei mercati in inglese**: il campo è traducibile, ma i mercati di esempio esistono solo in italiano.
- **Traduzioni inglesi del pannello**: molti file `Modules/Predict/lang/en` non hanno tutte le chiavi
  dell'italiano (etichette del back office). Il sito pubblico è coperto.
- **Test Cms**: `it uses user language with highest priority` fallisce anche prima di queste modifiche.
