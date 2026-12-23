---
title: "00 INDEX"
type: index
status: active
tags: [documentation]
created: 2026-09-26
updated: 2026-11-12
qmd: "twentyone theme docs indice stato non usato fixcity importato progetto predict classificazione cartelle"
issues: []
discussions: []
---

# 📚 Twenty One Theme - Documentation Index

**Path**: `laravel/Themes/TwentyOne/docs/`  
**Tema**: @Themes/TwentyOne

## Nel progetto Predict (base_predict_fila5) — tema pubblico attivo

In questo progetto TwentyOne **è** il tema del sito pubblico (`pub_theme`). Documenti di lavoro aggiornati:

| Documento | Contenuto |
|---|---|
| [front-office-audit.md](front-office-audit.md) | Verifica completa del front office del 12/11/2026: come rifarla, cosa è stato corretto, cosa resta |
| [build-process.md](build-process.md) | Build Vite, symlink `public_html/themes/TwentyOne`, build vecchie archiviate `.bak` |
| [stories/production-readiness.story.md](stories/production-readiness.story.md) | Story BMAD del rilascio in produzione (coordinamento tra agenti) |
| `../../../Modules/Predict/docs/manuale/` | Manuale d'uso (md + pdf) per tutte le figure |

La sezione seguente descrive lo stato del tema visto dal progetto Fixcity (2026-10-14).

## Stato del tema (verificato 2026-10-14)

TwentyOne esiste come codice ma **non e' il tema di Fixcity**: e' un tema importato dal progetto Predict (mercati di previsione). Prove:

- `pub_theme` vale `Sixteen` in tutti e 4 i `laravel/config/**/xra.php`; `public_html/themes/` contiene solo il link `Sixteen`.
- `app/Actions/Markets/ResolveFeaturedMarketsGridDataAction.php` importa `Modules\Predict\Actions\Homepage\GetHomepageMarketCardsAction`; `Modules\Predict` ha 30 occorrenze in `app/` e `resources/views/`, ma `laravel/Modules/` non contiene `Predict`. `resources/views/components/predict/` ha 21 componenti (market-card, multi-outcome-card, trading-form, hero-betting e altri).
- Nel codice del progetto `Themes\TwentyOne` compare solo nell'elenco PSR-4 di `RegisterRuntimePsr4NamespacesAction`; `composer.json` ha `extra.laravel.providers` vuoto e `app/Providers/` non esiste.
- E' un submodule (`gitmodules.ini`, `git@github.com:laraxot/theme_twentyone_fila5.git`) con `.git` proprio; ultimo commit 2026-10-08.
- Dei 286 `.md` in `docs/`, 154 citano Predict e 16 citano Fixcity.

Classificazione delle cartelle:

| Cartella | Ruolo | Nota |
|---|---|---|
| radice (186 `.md`) | legacy del progetto Predict, con regole di tema ancora valide | 49 coppie differiscono solo per maiuscole o `_`/`-` (es. `GSAP_ANIMATIONS_GUIDE.md` / `gsap-animations-guide.md`): triage in DOC-004, non cancellare. Questo indice ne nomina 13 |
| `wiki/` (42) | locale, canonica per governance | `index.md`, `log.md`, `concepts/` |
| `predict/` (34), `kalshi-analysis/` (4) | legacy, estranea a Fixcity | analisi di prodotti di mercati di previsione |
| `Main_files/` (36), `screenshots/` (24), `raw/` (12) | evidence | riferimenti statici e immagini; `raw/` e' immutabile |
| `bmad/`, `phpstan/`, `i18n/`, `memories/`, `llm-wiki/`, `roadmap/`, `root-md-files/`, `outputs/` | supporto | dossier, note di processo |
| `stories/` | canonica (cronologia BMAD) | creata il 2026-10-14: [stories/2026-10-14-docs-studio-stato-e-ingressi.story.md](stories/docs-studio-stato-e-ingressi.story.md) |

Build reale (`package.json`): `npm run build` (`vite build`, uscita in `./public` con `manifest.json`) e `npm run copy` (copia `./public/*` in `public_html/themes/TwentyOne/`, cartella oggi assente).

## Regole Strutturali

- [Directory Structure Rules](../../docs/directory-structure-rules.md) - vietati `lang/lang/` e `_docs/` nei temi

## 📄 Documenti

### Architettura
| File | Scopo |
|------|-------|
| architecture-ux-improvements.md | Architecture & UX |
| homepage-architecture.md | Homepage architecture |
| headernav-cms-architecture.md | Header/Nav CMS |
| footer-architecture.md | Footer architecture |

### Filament
| File | Scopo |
|------|-------|
| filament-5-implementation.md | Filament v5 setup |
| filament-tables-setup.md | Tables setup |

### GSAP & Animations
| File | Scopo |
|------|-------|
| gsap-animations-guide.md | GSAP guide |
| gsap-scrolltrigger-configuration.md | ScrollTrigger config |

### Frontend
| File | Scopo |
|------|-------|
| build-process.md | Build process |
| code-quality-analysis.md | Code quality |
| predict-detail-agnostic-contract.md | Contratto del detail page agnostico per container0/slug0 |
| order-book-multi-outcome-contract.md | Contratto UI: l'order book itera outcome, non tipi yes/no |

## 🔗 Riferimenti

- [Predict Module](../../Modules/Predict/docs/00-INDEX.md) - Main module
- [Xot Module](../../Modules/Xot/docs/00-index.md) - Base classes
- [AGENTS.md](../../../AGENTS.md) - Project guidelines

---

**Ultimo Aggiornamento**: 2026-03-26
