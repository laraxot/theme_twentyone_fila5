# Index

<!-- Consolidamento lossless: corpi sorgente verbatim, provenienza e sha256 per sezione. -->


## Fonte: docs/wiki/commands/INDEX.md {#fonte-docs-wiki-commands-index-md}

<!-- sha256:498c7ff041791f71516940816ecaf21cd7fa6e3fb31a859ac4c3b74e4489219c byte:1230 -->

---
title: "Commands Index"
type: index
created: 2026-05-11
updated: 2026-05-11
tags: [commands, index, on-demand]
related:
  - ../rules/00-TRIGGER_MAP.md
  - ../rules/on-demand-pattern.md
---

# Commands Index

Le Commands progettuali vivono qui, nel wiki del Theme **TwentyOne**, e vengono caricate **on-demand**.

> Vedi anche → [Trigger Map](../rules/00-TRIGGER_MAP.md)

## Regola

1. individua il trigger del task
2. consulta `../rules/00-TRIGGER_MAP.md`
3. se serve, esegui `qmd search "<topic>"`
4. leggi solo la Commands wiki pertinente

## Pattern di caricamento

| Pattern | Comando |
|---------|---------|
| Carica Commands specifica | `Read ../commands/<name>.md` |
| Ricerca semantica | `qmd search "<topic>"` |
| Via trigger map | Consulta `../rules/00-TRIGGER_MAP.md` |

## Note

- La sorgente di verita' per le Commands e' sempre il wiki locale
- Non embeddare Commands nei prompt di avvio
- Per Commands globali, consulta il [wiki root](../../docs/wiki/commands/INDEX.md)

## Aggiungere una Nuova COMMANDS

1. Crea `../commands/<nome>.md` con contenuto completo
2. Aggiungi la voce in `../rules/00-TRIGGER_MAP.md`
3. Aggiorna questo indice se la Commands e' ricorrente
4. Committa: `docs: add commands <nome>`


## Fonte: docs/wiki/concepts/INDEX.md {#fonte-docs-wiki-concepts-index-md}

<!-- sha256:c00a2de0bbb53c97c912508a86572fb52122f381ca76491c03d6cec1294424e4 byte:450 -->

---
title: "concepts index — TwentyOne"
type: index
tags: [concepts, TwentyOne]
created: 2026-05-11
updated: 2026-06-06
---

# concepts Index — TwentyOne

| Concetto | File |
|----------|------|
| Folio `container0` Filament way | [folio-container0-filament-way.md](concepts/folio-container0-filament-way.md) |

Concetti specifici del tema TwentyOne. Carica on-demand via `qmd search` o consulta il [trigger map root](/docs/wiki/rules/00-TRIGGER_MAP.md).


## Fonte: docs/wiki/index.md {#fonte-docs-wiki-index-md}

<!-- sha256:14b4ec02e9da4ae870bb9c60f7f5653cb3d04b631fbff2c229532ad77cde40b4 byte:4312 -->

---
title: "TwentyOne Theme Wiki Index"
type: index
tags: [twentyone, theme, wiki, index]
created: 2026-04-15
updated: 2026-06-05
qmd: "twentyone theme wiki index second brain harness"
issues:
  - "https://github.com/laraxot/base_fixcity_fila5/issues/272"
discussions:
  - "https://github.com/laraxot/base_fixcity_fila5/discussions/273"
related:
  - ../../../../docs/wiki/concepts/hackernoon-ai-coding-tips-fixcity-map.md
  - ../../../../docs/wiki/bmad/architecture.md
  - ../../../../docs/wiki/rules/wiki-markdown-frontmatter-mandatory.md
  - ../../docs/wiki/concepts/ai-harness-theme-discipline.md
---

# TwentyOne Theme LLM Wiki

## AI / second brain

- [hackernoon-ai-coding-tips-fixcity-map](../../../../docs/wiki/concepts/hackernoon-ai-coding-tips-fixcity-map.md)
- [second-brain-local-discipline](concepts/second-brain-local-discipline.md) — stub tema
- [llm-wiki prompt](../../../../bashscripts/tools/prompts/llm-wiki.txt)
- [bmad/architecture](../../../../docs/wiki/bmad/architecture.md)
- [ai-harness-theme-discipline](../../docs/wiki/concepts/ai-harness-theme-discipline.md)
- [second-brain-operating-model](../../docs/wiki/concepts/second-brain-operating-model.md)


Indice operativo del wiki TwentyOne.

## Struttura canonica (sacra)

- [concepts/](./concepts/): Pattern architetturali e metodologie tema.
- [entities/](./entities/): Componenti e layout chiave.
- [sources/](./sources/): Dati di ricerca e link esterni.
- [comparisons/](./comparisons/): Implementazioni alternative.
- [decisions/](./decisions/): Decisioni design tema.
- [troubleshooting/](./troubleshooting/): Problemi noti e soluzioni.
- [_archive/](./_archive/): Documentazione legacy.
- [_templates/](./_templates/): Template standard.

## Regole collegate

- [forbidden-folders-rule](../../../../docs/wiki/concepts/forbidden-folders.md): Vincoli strutturali strict.
- [llm-wiki-standard](../../../../docs/project/karpathy-llm-wiki-adoption.md): Mapping repository e ciclo di vita conoscenza.
- [laravel12-lang-path-rule](concepts/laravel12-lang-path-rule.md): Path corrette Laravel 12.
- [theme-css-only-parity-rule](../../../../laravel/Themes/Sixteen/docs/wiki/concepts/theme-css-only-parity-rule.md): CSS solo in tema, non inline.
- [phpmd-standalone-phar-rule](../../../../docs/wiki/concepts/phpmd-standalone-phar-rule.md): quality gates del tema con PHPMD standalone `.phar`, mai via Composer.

## Scopo TwentyOne Theme

Tema alternativo zen-agnostic con design kinetic, GSAP animations e integrazione CMS.

## Compiled Pages

| Pagina | Tipo | Argomento | Data |
|--------|------|-----------|------|
| [twentyone-theme](overviews/twentyone-theme.md) | Overview | Zen agnostic, kinetic design | 2026-04-21 |
| [ridondanze-hub-twentyone-xot](concepts/ridondanze-hub-twentyone-xot.md) | Concept | Ridondanza: hub tema ↔ Xot | 2026-05-21 |

- Usare componenti Blade riutilizzabili (vedi [blade-component-extraction-governance](../../../../docs/wiki/concepts/blade-component-extraction-governance.md))
- Estendere XotBase classes per Folio pages (vedi [xotbase-check](../../../../docs/wiki/concepts/xotbase-check.md))
- Usare GSAP per animazioni kinetic (vedi [kinetic-web-design](../../../../docs/wiki/concepts/kinetic-web-design.md))

## Bad Practices

- NON creare Service classes - usare Actions (vedi [actions-over-services-governance](https://github.com/laraxot/base_fixcity_fila5/blob/main/.opencode/skills/actions-over-services-governance/SKILL.md))
- NON usare `dehydrated(false)` nei trait - blocca salvataggio (vedi Geo CoordinatePicker fix)
- NON hardcodare animazioni - usare config tema

## False Friends

- `dehydrated(false)` sembra mantenere il campo nei dati ma blocca il salvataggio (vedi [coordinate-picker-filament5-save-pattern](../../Geo/docs/wiki/concepts/coordinate-picker-filament5-save-pattern.md))
- `live()` in Filament non rende il campo sempre live - serve `$applyStateBindingModifiers()` (vedi [coordinate-picker-state-binding-rule](../../Geo/docs/wiki/concepts/coordinate-picker-state-binding-rule.md))

## Troubleshooting

| Pagina | Tipo | Argomento |
|--------|------|-----------|
| [twentyone-theme](overviews/twentyone-theme.md) | Overview | Zen agnostic theme |

Aggiornato: 2026-04-28

## Raccolte tematiche

- [Funzionalita](reference/raccolta-funzionalita.md) · 3 fonti


## Fonte: docs/wiki/memories/INDEX.md {#fonte-docs-wiki-memories-index-md}

<!-- sha256:cf73dbc1085c8d5ba9196a031b3bf1841f632b251acab2433c3146919e7b2a98 byte:1230 -->

---
title: "Memories Index"
type: index
created: 2026-05-11
updated: 2026-05-11
tags: [memories, index, on-demand]
related:
  - ../rules/00-TRIGGER_MAP.md
  - ../rules/on-demand-pattern.md
---

# Memories Index

Le Memories progettuali vivono qui, nel wiki del Theme **TwentyOne**, e vengono caricate **on-demand**.

> Vedi anche → [Trigger Map](../rules/00-TRIGGER_MAP.md)

## Regola

1. individua il trigger del task
2. consulta `../rules/00-TRIGGER_MAP.md`
3. se serve, esegui `qmd search "<topic>"`
4. leggi solo la Memories wiki pertinente

## Pattern di caricamento

| Pattern | Comando |
|---------|---------|
| Carica Memories specifica | `Read ../memories/<name>.md` |
| Ricerca semantica | `qmd search "<topic>"` |
| Via trigger map | Consulta `../rules/00-TRIGGER_MAP.md` |

## Note

- La sorgente di verita' per le Memories e' sempre il wiki locale
- Non embeddare Memories nei prompt di avvio
- Per Memories globali, consulta il [wiki root](../../docs/wiki/memories/INDEX.md)

## Aggiungere una Nuova MEMORIES

1. Crea `../memories/<nome>.md` con contenuto completo
2. Aggiungi la voce in `../rules/00-TRIGGER_MAP.md`
3. Aggiorna questo indice se la Memories e' ricorrente
4. Committa: `docs: add memories <nome>`


## Fonte: docs/wiki/rules/INDEX.md {#fonte-docs-wiki-rules-index-md}

<!-- sha256:8e27a88ba67ae00e7abe7f81c89ae806f24d5a0b4ecbfc3e6fc81297bbcf3abe byte:1185 -->

---
title: "Rules Index"
type: index
created: 2026-05-11
updated: 2026-05-11
tags: [rules, index, on-demand]
related:
  - ../rules/00-TRIGGER_MAP.md
  - ../rules/on-demand-pattern.md
---

# Rules Index

Le Rules progettuali vivono qui, nel wiki del Theme **TwentyOne**, e vengono caricate **on-demand**.

> Vedi anche → [Trigger Map](../rules/00-TRIGGER_MAP.md)

## Regola

1. individua il trigger del task
2. consulta `../rules/00-TRIGGER_MAP.md`
3. se serve, esegui `qmd search "<topic>"`
4. leggi solo la Rules wiki pertinente

## Pattern di caricamento

| Pattern | Comando |
|---------|---------|
| Carica Rules specifica | `Read ../rules/<name>.md` |
| Ricerca semantica | `qmd search "<topic>"` |
| Via trigger map | Consulta `../rules/00-TRIGGER_MAP.md` |

## Note

- La sorgente di verita' per le Rules e' sempre il wiki locale
- Non embeddare Rules nei prompt di avvio
- Per Rules globali, consulta il [wiki root](../../docs/wiki/rules/INDEX.md)

## Aggiungere una Nuova RULES

1. Crea `../rules/<nome>.md` con contenuto completo
2. Aggiungi la voce in `../rules/00-TRIGGER_MAP.md`
3. Aggiorna questo indice se la Rules e' ricorrente
4. Committa: `docs: add rules <nome>`


## Fonte: docs/wiki/skills/INDEX.md {#fonte-docs-wiki-skills-index-md}

<!-- sha256:828fdc333348e06b23cee36c0e360fc525dce537d8a0db41df48013f43ce2608 byte:1200 -->

---
title: "Skills Index"
type: index
created: 2026-05-11
updated: 2026-05-11
tags: [skills, index, on-demand]
related:
  - ../rules/00-TRIGGER_MAP.md
  - ../rules/on-demand-pattern.md
---

# Skills Index

Le Skills progettuali vivono qui, nel wiki del Theme **TwentyOne**, e vengono caricate **on-demand**.

> Vedi anche → [Trigger Map](../rules/00-TRIGGER_MAP.md)

## Regola

1. individua il trigger del task
2. consulta `../rules/00-TRIGGER_MAP.md`
3. se serve, esegui `qmd search "<topic>"`
4. leggi solo la Skills wiki pertinente

## Pattern di caricamento

| Pattern | Comando |
|---------|---------|
| Carica Skills specifica | `Read ../skills/<name>.md` |
| Ricerca semantica | `qmd search "<topic>"` |
| Via trigger map | Consulta `../rules/00-TRIGGER_MAP.md` |

## Note

- La sorgente di verita' per le Skills e' sempre il wiki locale
- Non embeddare Skills nei prompt di avvio
- Per Skills globali, consulta il [wiki root](../../docs/wiki/skills/INDEX.md)

## Aggiungere una Nuova SKILLS

1. Crea `../skills/<nome>.md` con contenuto completo
2. Aggiungi la voce in `../rules/00-TRIGGER_MAP.md`
3. Aggiorna questo indice se la Skills e' ricorrente
4. Committa: `docs: add skills <nome>`
