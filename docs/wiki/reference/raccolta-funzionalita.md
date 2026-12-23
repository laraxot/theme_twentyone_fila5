---
title: "TwentyOne · Funzionalita"
type: reference
qmd: "TwentyOne Funzionalita indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# TwentyOne · Funzionalita

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [README](#readme-a876a52fb6) · `raw/README.md`
- [Raw Sources — TwentyOne](#index-227028dd74) · `raw/index.md`
- [LLM Wiki del Tema TwentyOne](#llm-wiki-b41291b5ca) · `wiki/index/llm-wiki.md`

<a id="readme-a876a52fb6"></a>

## README

Fonte `raw/README.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
module: theme
topic: README
canonical: ../../../docs/shared-components/README-Modules.md
~~~

</details>

See canonical documentation: ../../../docs/shared-components/README-Modules.md


<a id="index-227028dd74"></a>

## Raw Sources — TwentyOne

Fonte `raw/index.md`

# Raw Sources — TwentyOne

Questo layer contiene le fonti grezze: documenti immutabili che l'LLM legge ma non modifica.

## Cosa appartiene al layer raw

Il layer raw per questo modulo/tema è **l'intera cartella `docs/`** (esclusa `docs/wiki/`):

| Cartella / file | Tipo |
|----------------|------|
| `docs/*.md` | Documentazione operativa, regole, guide |
| `docs/stories/` | User stories e specifiche |
| `docs/archived/` | Documenti superati ma consultabili |
| `docs/raw/` | Dump HTML, JSON, asset di analisi (questa cartella) |
| `docs/prompts/` | Prompt e istruzioni agentiche |

## Regola

> **I file raw non vengono riscritti.**
> Se serve una sintesi, va in `docs/wiki/`, non nella fonte.

## Dove va la sintesi

→ `docs/wiki/index.md` — catalogo dei nodi di conoscenza
→ `docs/wiki/log.md` — log append-only degli ingest
→ `docs/wiki/concepts/`, `entities/`, `summaries/` — pagine wiki tematiche

## Schema di riferimento

→ `docs/.schema/WIKI_SCHEMA.md` (root progetto)
→ `docs/project/llm-wiki-module-adoption.md` (guida per moduli/temi)

---

*Ultimo aggiornamento: 2026-04-15*


<a id="llm-wiki-b41291b5ca"></a>

## LLM Wiki del Tema TwentyOne

Fonte `wiki/index/llm-wiki.md`

# LLM Wiki del Tema TwentyOne

Il tema TwentyOne usa `docs/wiki` come livello stabile per architettura, rendering CMS, blocchi e design system.

Prima di modificare il tema:

1. Cercare in QMD nella collezione `predict-themes-docs`.
2. Leggere gli indici canonici del tema.
3. Verificare se il tema deve restare bridge-only o se il dato appartiene a un modulo.
4. Aggiornare la wiki quando cambiano contratti dei blocchi, asset, Vite, layout o rendering CMS.

Comandi utili:

```bash
qmd search "TwentyOne x-page home.json" -c predict-themes-docs
qmd query "come funziona il rendering CMS del tema TwentyOne"
```
