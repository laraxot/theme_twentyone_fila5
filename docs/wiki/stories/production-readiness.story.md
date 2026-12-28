---
title: "Pronto per la produzione: sicurezza, regole, discussione, SEO, test"
type: story
status: done
created: 2026-11-10
updated: 2026-11-10
related:
  - ../../../../Modules/Predict/docs/produzione-checklist.md
---

# Story: pronto per la produzione

**Come** gestore del progetto **voglio** poter mettere online Predict senza falle e con una guida
chiara **così che** i giocatori possano usarlo in sicurezza.

## Fatto (verificato 2026-11-10)

- [x] Rimossi da `public_html` phpinfo/debug/test (`*.php.bak`, ignorati da git).
- [x] `PlaceBetPage` rotta archiviata; cluster Test e TransactionResource solo `app()->isLocal()`.
- [x] `BetHeaderAction` → `PlaceBetAction` (prima `ArticleAggregate::rating()` azzerava il saldo a 1000).
- [x] Riquadro Regole (resolution_source, fallback_source, cancellation_rule) + campi nel pannello.
- [x] Discussione pubblica (`predict.market-discussion`, modulo Comment, rate limit 5/10 min).
- [x] SEO/OG per mercato (title, description) e immagine social del tema; metatag tenant ripuliti.
- [x] `SeedAiPredictsAction` (colonna inesistente) e resolver rotte Folio (TypeError con model).
- [x] Test: `.env.testing` per connessioni ereditate; nuovo `MultiOutcomeMarketLifecycleTest` verde;
      Unit Predict verdi; RefreshDatabase tolto dai Feature (vietato).
- [x] `produzione-checklist.md`, manuale (2.8, 3.5, 5, 7, 10, 11) e PDF aggiornati.

## Fatto (verificato 2026-11-10 sera, flussi nel browser)

- [x] Test Predict: 102 verdi (erano 65 falliti). Isolamento con transazione su tutte le connessioni
      dello stesso database (`Modules/Predict/tests/TestCase.php`); test obsoleti archiviati `.bak`.
- [x] Registrazione: 500 dopo la creazione dell'account (`LoginListener` + modello utente del progetto).
- [x] Sito inglese (404 su `/en/...`: montaggio Folio sulla radice in `app/Providers/FolioServiceProvider.php`),
      `/de` `/es` in errore, link senza lingua → redirect localizzato.
- [x] Home: CTA relative rotte, promesse false nella CTA finale; link privacy della registrazione.
- [x] `XotData` (modulo Xot condiviso): profilo in memoria legato all'utente; `Cms` foot con `@livewireScripts`.
- [x] Nuovo: annullamento mercato con rimborso (`CancelMarketAction`), condivisione mercato,
      `RunInSharedTransactionAction`, `GetPublicPlayerNamesAction`, `BackOfficeDemoUserSeeder`.
- [x] Pannello del gestore: pulsanti con nome, risposte con barra, segnaposto di traduzione sostituiti.
- [x] Manuale (2.4, 2.7, 2.8, 3.4, 3.5, 5, 10.7, 11) con nuove schermate; PDF rigenerati.

## Fatto (2026-11-11)

- [x] Segui il mercato (`predict_watchlists`, `predict.watch-button`) e campanella con notifiche vere
      (`MarketSettledNotification`, `NotifyMarketSettledAction`, `predict.notifications-bell`); prima
      la campanella mostrava un testo inventato.
- [x] Saldo in alto dal vivo (`predict.header-credits`, evento `credits-updated`).
- [x] Anteprima social per mercato (`RenderMarketShareImageAction`, GD + font Inter OFL nel modulo);
      `Cms` Head con prop `image` (modulo condiviso).
- [x] `GetMarketStateAction` unica per sito e pannello; scheda del pannello leggibile.
- [x] `public_html/themes/<tema>` = symlink RELATIVO `../../laravel/Themes/<tema>/public`;
      `xot:theme-link` (modulo Xot) ora crea link relativi; `npm run copy` non serve più.
- [x] Verifica completa del front office (12/11, issue #239): giro automatico Playwright + axe-core su
      ~170 pagine (ospite/giocatore, it/en, computer/telefono) e viaggi completi nel browser. Corretti:
      password dimenticata (broker e layout email), pagine personali aperte agli ospiti (PageSlugMiddleware),
      filtro categorie, *I miei dati*, pagine auth "Genesis", 404 e testi inglesi, link `?lang=`, doppioni
      (redirect 301), `/it/dashboard` 500, ₿ nei crediti, accessibilità telefono, margini.
      Report: `Themes/TwentyOne/docs/front-office-audit.md`.
- [x] Asset dei moduli (11/11): `public_html/assets/<modulo>` → `../../laravel/Modules/<Modulo>/public`
      (link relativi con `xot:module-link`), `public_html/assets/.gitignore` e `public_html/themes/.gitignore`
      generati dai comandi (`nome/` + `/nome`: git vede il link come file). Copie committate (`chart`,
      `blog`, `predict`) rinominate `.bak`; logo e screenshot di Predict spostati in `Modules/Predict/public/img`;
      `AssetAction` serve da `public/` senza copiare. Doc: `Modules/Xot/docs/console/commands/xot-asset-links.md`.
- [x] Test Xot: `php artisan xot:build-test-sqlite --path=database/predict_data_test.sqlite` →
      da 994 a 133 falliti (i restanti riguardano altri progetti o il submodule bashscripts).
- [x] Vendita prima del risultato (`SellPositionAction`, `predict.my-positions`, colonne `sold_at`,
      `sold_for`): incasso = quote × prezzo dopo la vendita, nessun guadagno comprando e rivendendo subito.
- [x] Classifica per periodo (`GetLeaderboardAction`, `predict.leaderboard`): risultato delle
      previsioni, bonus esclusi; pagine `leaderboard*.json` del tenant puntano al nuovo blocco.
- [x] Predict: 113 test verdi; i test restano in `Modules/<Modulo>/tests`, mai in `laravel/tests`.

## Da fare (per altri agenti)

- Cartella di configurazione del tenant per il dominio di produzione (dominio non noto).
- Moduli condivisi da riportare upstream: `Cms` (FolioVoltServiceProvider, foot, Head `image`),
  `Xot` (XotData, ThemeLinkCommand, ModuleLinkCommand, LinkPublicFolderAction, AssetAction public-first),
  `Cms` (PageSlugMiddleware rotte a un segmento), `User` (BuildPasswordResetUrlAction con email).
- Test del modulo Xot: 133 falliti dopo aver costruito il file SQLite (validazione `de`, pagine
  impostazioni dei moduli, script di `bashscripts` assente). **Attenzione**: la suite Xot scrive nei file
  veri (`config/local/<tenant>/metatag.php`, `information_schema_tables.json`, `public_html/tests/`,
  `laravel/Xot`) e rigenera l'autoload di composer senza plugin (da root il sito va in 500:
  `COMPOSER_ALLOW_SUPERUSER=1 composer dump-autoload`). Va isolata prima di lanciarla in CI.
- Funzioni dei concorrenti ancora da fare: avviso di cambio forte, leghe per livello, mercati proposti dai giocatori.
