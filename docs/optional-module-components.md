---
title: Componenti di moduli opzionali nel tema
type: rule
scope: [theme-twentyone]
created: 2026-12-27
updated: 2026-12-27
issues: ["laraxot/base_passaparola_fila5#14"]
---

# Componenti di moduli opzionali nel tema

TwentyOne è usato da progetti con moduli diversi (Predict sì, Passaparola no). Un componente
`<x-modulo::...>` o un link a una pagina di un modulo che nel progetto non c'è manda la pagina
in errore (componente sconosciuto) o porta a un 404.

## Regola

- Layout, header, footer e barra mobile richiamano componenti e pagine di un modulo specifico
  solo dentro `\Nwidart\Modules\Facades\Module::isEnabled('<Modulo>')`.
- Dentro la guardia il componente si scrive `<x-dynamic-component component="modulo::nome" />`,
  mai `<x-modulo::nome />`: Blade risolve i tag dei componenti in **compilazione**, anche dentro
  un `@if` falso, e la pagina va in errore lo stesso.
- I blocchi di un modulo (`components/blocks/predict/*`) non servono la guardia: compaiono solo
  se il contenuto CMS del progetto li usa.

## Dove si applica oggi

| File | Cosa è condizionato |
|---|---|
| `resources/views/components/layouts/app.blade.php` | `predict::daily-bonus`, `predict::win-celebration` (dinamici) |
| `resources/views/layouts/mobile_tabs.blade.php` | tab Mercati (`/predicts`) e Classifica (`/leaderboard`); Cerca e Account restano per tutti |

Test di regressione: `tests/Unit/OptionalModuleComponentsContractTest.php` (la correzione era
già stata persa una volta con una sincronizzazione).
