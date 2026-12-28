---
title: "STORY — governance ADR e contratti (harness laravelday)"
type: story
status: done
date: 2026-11-26
owner: TwentyOne
related:
  - ../adr/0001-agnostic-container0-pages.md
  - ../../../Modules/Xot/docs/stories/0042-laravel-day-harness-adoption.story.md
  - ../../../Modules/Xot/docs/adr/0012-behavioral-contract-governance.md
---

# Governance ADR e contratti (harness laravelday)

## Obiettivo

Adottare il pattern workshop laravelday **a livello di package owner**: almeno un ADR substantive
(Contesto, Driver, Alternative, Decisione, Conseguenze, Conferma) e contratti locali, senza un secondo
workflow agente. Xot resta owner delle regole trasversali.

## Stato

- [x] ADR substantive owner: [container0 agnostico](../../adr/0001-agnostic-container0-pages.md)
- [x] Indice `docs/adr/README.md` aggiornato con link relativi
- [x] Gate `PackagesHaveContractsAndAdrTest` verde (substantive ADR + sezioni minime)

## Criteri di accettazione

- ≥1 ADR del package con tutte le sezioni substantive.
- Nessun nome file con date; docs solo nelle cartelle `docs/` esistenti.
- Nessun commit richiesto da questa story.
