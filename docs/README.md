# Readme

<!-- Consolidamento lossless: corpi sorgente verbatim, provenienza e sha256 per sezione. -->


## Fonte: docs/00-INDEX.md {#fonte-docs-00-index-md}

<!-- sha256:8895f43f4919c5033700ef0258178a733a44379885a0d783fa1f9b8d9efd1b62 byte:4686 -->

---
title: "00 INDEX"
type: index
status: active
tags: [documentation]
created: 2026-09-26
updated: 2026-12-23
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
| [stories/production-readiness.story.md](wiki/stories/production-readiness.story.md) | Story BMAD del rilascio in produzione (coordinamento tra agenti) |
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
| `stories/` | canonica (cronologia BMAD) | [Verifica degli indici](wiki/stories/docs-index-audit.story.md) |

Build reale (`package.json`): `npm run build` (`vite build`, uscita in `./public` con `manifest.json`) e `npm run copy` (copia `./public/*` in `public_html/themes/TwentyOne/`, cartella oggi assente).

## Regole Strutturali

- Struttura delle cartelle - vietati `lang/lang/` e `_docs/` nei temi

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

- [Predict Module](../../../Modules/Predict/docs/00-INDEX.md) - Main module
- [Xot Module](../../../Modules/Xot/docs/00-index.md) - Base classes
- [AGENTS.md](../../../AGENTS.md) - Project guidelines

---

**Ultimo Aggiornamento**: 2026-03-26


## Fonte: docs/README.md {#fonte-docs-readme-md}

<!-- sha256:f05a3c19d80ee7119954560c183cc58675a21a34b83c5bc8268dcea3a59198c5 byte:4238 -->

---
title: "TwentyOne Module Documentation"
type: documentation
tags: [module, documentation]
created: 2026-06-05
updated: 2026-06-05
---

# TwentyOne Theme Documentation

## Introduzione
TwentyOne è un tema moderno e performante per Laravel, basato su Tailwind CSS e Vite.
Questo tema è progettato per offrire una soluzione robusta e facilmente personalizzabile
per le applicazioni Laravel e per integrarsi con l'ecosistema moduli del progetto.

## Caratteristiche Principali
- 🎨 Design moderno con Tailwind CSS
- ⚡ Build system ottimizzato con Vite
- 📱 Responsive design
- 🔧 Facilmente personalizzabile
- 🚀 Performance ottimizzate

## Struttura del Tema
```
TwentyOne/
├── app/              # Componenti PHP del tema
├── docs/             # Documentazione
├── public/           # Assets pubblici
├── resources/        # Risorse frontend
├── scripts/          # Script di utilità
└── Main_files/       # File principali del tema
```

## Requisiti
- PHP >= 8.3
- Laravel 11.x (12-ready)
- Node.js >= 18.0
- NPM >= 9.0
- Compatibile con Filament 4.x (dove applicabile nelle integrazioni admin)

## Installazione
1. Clona il repository nella cartella `laravel/Themes/TwentyOne`
2. Esegui `composer install` per installare le dipendenze PHP
3. Esegui `npm install` per installare le dipendenze JavaScript
4. Esegui `npm run build` per compilare gli asset del tema in `public/`
5. Esegui `npm run copy` per pubblicare manifest e asset in `public_html/themes/TwentyOne`

## Configurazione
Il tema può essere configurato attraverso i seguenti file:
- `tailwind.config.js` - Configurazione Tailwind CSS
- `vite.config.js` - Configurazione Vite
- `theme.json` - Configurazioni specifiche del tema

## Sviluppo
Per iniziare lo sviluppo:
1. Esegui `npm run dev` per avviare il server di sviluppo Vite
2. Modifica i file nella cartella `resources`
3. Le modifiche verranno automaticamente compilate

## Build per Produzione
Per creare una build ottimizzata per la produzione:
```bash
npm run build
npm run copy
```

Nel progetto corrente il solo `npm run build` non basta: Laravel legge gli asset del tema dal path runtime `public_html/themes/TwentyOne`, quindi dopo ogni build serve la copia verso quella destinazione.

## Personalizzazione
Il tema può essere personalizzato in diversi modi:
1. Modificando i file nella cartella `resources`
2. Sovrascrivendo i componenti nella cartella `app`
3. Aggiungendo nuovi stili in `resources/css`

## Troubleshooting
Per problemi comuni, consulta la documentazione nella cartella `docs`:
- [Vite Manifest Error](../archive/docs-legacy/root/vite-manifest-error.md)
- [Vite Error](../archive/docs-legacy/root/vite-error.md)
- [Publishing](../archive/docs-legacy/root/publishing.md)
- [Section Template Contract](section-template-contract.md)

## Documentazione correlata

- [Componenti di moduli opzionali](optional-module-components.md): Predict e altri moduli solo dove sono attivi
- `laravel/Themes/TwentyOne/docs/` - Documentazione del tema
- `project_docs/` - Documentazione di progetto (architettura, sviluppo)
- `project_docs/roadmaps/` - Roadmap master e stato avanzamento

## LLM Wiki Workflow

- Canonical wiki layer: [../../../../docs/wiki/README.md](../../../../docs/wiki/README.md)
- Compiled index: [../../../../docs/wiki/index.md](../../../../docs/wiki/index.md)

## Contribuire
Le contribuzioni sono benvenute! Per contribuire:
1. Crea un fork del repository
2. Crea un branch per la tua feature
3. Invia una pull request

## Licenza
Questo tema è rilasciato sotto la licenza MIT. Vedi il file [LICENSE](../LICENSE) per maggiori dettagli. 


## Standard Rules & Workflow

- [[BMAD Method](../../../../docs/wiki/concepts/bmad-method.md)]
- [[Context Engineering](../../../../docs/wiki/concepts/context-engineering.md)]
- [[LLM Wiki Governance](../../../../docs/wiki/concepts/llm-wiki-governance.md)]

## Documentation

- [On-Demand Pattern](ON-DEMAND-PATTERN.md) — Pattern per caricamento efficiente
- [QMD Setup](../archive/docs-legacy/root/QMD-SETUP.md) — Configurazione ricerca locale
- [Performance](PERFORMANCE-OPTIMIZATION.md) — Metriche e best practice
- [Project Structure](project-structure.md) — Directory layout


## Fonte: docs/index.md {#fonte-docs-index-md}

<!-- sha256:6d41a816e020e401bdbbac7e7005f212968644ea777f042538eaa5d7c294a75b byte:20935 -->

---
title: "TwentyOne Theme — Docs Index"
type: index
tags: [twentyone, theme, docs, index]
created: 2026-09-03
updated: 2026-09-03
---

# TwentyOne Theme — Indice documentazione

Indice organizzato per argomento di `Themes/TwentyOne/docs/`. Nessun file esistente e' stato
rinominato o cancellato: i documenti duplicati o superati sono raggruppati in
[Storico / da consolidare](#storico--da-consolidare) invece di essere rimossi.

Indici correlati gia' esistenti (non sostituiti da questo file):
- [00-INDEX.md](README.md#fonte-docs-00-index-md) — indice storico precedente, per argomento architettura/Filament/GSAP
- [wiki/index.md](wiki/index.md#fonte-docs-wiki-index-md) — second brain / wiki LLM del tema (concepts, entities, decisions, rules...)
- [raw/index.md](wiki/reference/raccolta-funzionalita.md#index-227028dd74) — layer "raw" (fonti immutabili) e regola raw vs wiki
- [predict/README.md](wiki/predict/README.md) — indice della documentazione Predict specifica del tema
- [phpstan/README.md](wiki/phpstan/README.md) — nota su errori Vite manifest (vedi anche sezione Build)

## Overview e policy documentali

- [README.md](README.md#fonte-docs-readme-md) — presentazione tema, installazione, build, struttura
- [readme-en.md](README.md#fonte-docs-readme-en-md) — presentazione in inglese
- [docs-root-policy.md](docs-root-policy.md) — regola: unico root documentale `docs/`, niente `_docs/`
- [project-structure.md](project-structure.md) — layout directory del tema
- [ON-DEMAND-PATTERN.md](ON-DEMAND-PATTERN.md) — pattern di caricamento efficiente della conoscenza
- [QMD-SETUP.md](../archive/docs-legacy/root/QMD-SETUP.md) — configurazione ricerca locale (QMD)
- [PERFORMANCE-OPTIMIZATION.md](PERFORMANCE-OPTIMIZATION.md) — metriche e best practice performance

## Metodologia e qualita' del processo

- [bmad-methodology.md](../archive/docs-legacy/root/bmad-methodology.md) — metodologia BMAD applicata al tema
- [gsd-methodology.md](../archive/docs-legacy/root/gsd-methodology.md) — metodologia GSD
- [gsd-workflow.md](../archive/docs-legacy/root/gsd-workflow.md) — workflow operativo GSD
- [error-handling-process.md](../archive/docs-legacy/root/error-handling-process.md) — processo di gestione errori
- [quality-tools.md](../archive/docs-legacy/root/quality-tools.md) — strumenti di qualita' usati nel tema
- [actions.md](actions.md) — azioni (Spatie Queueable Actions) del tema
- [code-quality-analysis.md](../archive/docs-legacy/root/code-quality-analysis.md) — analisi qualita' del codice (riferimento corrente; altre analisi datate in Storico)
- [stories/blade-i18n-no-hardcoded-text.story.md](wiki/stories/blade-i18n-no-hardcoded-text.story.md) — niente testi fissi nelle Blade: chiavi `pub_theme::` in it, en, de, es (prima meta' del tema)

## Regole strutturali e naming

- [file-naming-rules.md](file-naming-rules.md) — regole di naming file
- [module-namespace-rules.md](module-namespace-rules.md) — regole namespace moduli
- [provider-inheritance-rules.md](provider-inheritance-rules.md) — regole ereditarieta' service provider
- [no-ai-tool-scaffold-dirs.md](no-ai-tool-scaffold-dirs.md) — divieto cartelle di scaffold generate da AI tool
- [BLADE_OLD_FILES_IN_PAGES_RULE.md](blade-old-files-in-pages-rule.md) — regola file Blade legacy in `pages/`
- [route-names-philosophy.md](../archive/docs-legacy/root/route-names-philosophy.md) — filosofia naming delle route
- [routing-architecture.md](routing-architecture.md) — architettura del routing del tema
- [section-template-contract.md](section-template-contract.md) — contratto dei template di sezione

## Architettura tema e filosofia Zen

- [blade-generic-architecture.md](blade-generic-architecture.md) — architettura Blade generica/agnostica
- [ZEN_ARCHITECTURE_PHILOSOPHY.md](zen-architecture-philosophy.md) — filosofia architetturale Zen
- [zen-naked-page-philosophy.md](../archive/docs-legacy/root/zen-naked-page-philosophy.md) — filosofia "naked page"
- [THEME_PHILOSOPHY_ZEN.md](theme-philosophy-zen.md) — filosofia generale del tema Zen
- [theme-architecture-zen-blade-naming.md](../archive/docs-legacy/root/theme-architecture-zen-blade-naming.md) — convenzioni naming file Blade
- [layout-architecture-philosophy.md](../archive/docs-legacy/root/layout-architecture-philosophy.md) — filosofia architettura layout
- [filament-philosophy.md](filament-philosophy.md) — filosofia d'uso componenti Filament nel tema
- [JSON_ARCHITECTURE.md](json-architecture.md) — architettura basata su configurazione JSON
- [single-design-system-policy.md](single-design-system-policy.md) — policy design system unico
- [SEMANTIC_CSS_GUIDE.md](semantic-css-guide.md) — guida CSS semantico

## UI e frontend

- [components.md](components.md) — componenti Blade del tema
- [VOLT_CLASS_BASED_COMPONENTS.md](volt-class-based-components.md) — componenti Volt class-based
- [dark-light-mode.md](dark-light-mode.md) — gestione tema chiaro/scuro
- [filters-collapsible-philosophy.md](../archive/docs-legacy/root/filters-collapsible-philosophy.md) — filosofia filtri collassabili
- [icon-rendering-policy.md](icon-rendering-policy.md) — policy di rendering icone

## GSAP, animazioni e kinetic design

- [gsap-animations-guide.md](../archive/docs-legacy/root/gsap-animations-guide.md) — guida generale animazioni GSAP
- [gsap-scrolltrigger-configuration.md](../archive/docs-legacy/root/gsap-scrolltrigger-configuration.md) — configurazione ScrollTrigger
- [GSAP_SCROLLTRIGGER_THEME_GUIDE.md](gsap-scrolltrigger-theme-guide.md) — guida ScrollTrigger applicata al tema
- [cinematic-particles-philosophy.md](../archive/docs-legacy/root/cinematic-particles-philosophy.md) — filosofia particelle cinematiche
- [kinetic-design.md](../archive/docs-legacy/root/kinetic-design.md) — principi di kinetic design
- [kinetic-web-design-spec.md](../archive/docs-legacy/root/kinetic-web-design-spec.md) — specifica kinetic web design
- [modern-web-design-guidelines.md](../archive/docs-legacy/root/modern-web-design-guidelines.md) — linee guida design moderno
- [web-design-study.md](../archive/docs-legacy/root/web-design-study.md) — studio di design web
- [web-effectiveness-rules-inputcomm.md](../archive/docs-legacy/root/web-effectiveness-rules-inputcomm.md) — regole di efficacia web (input/comunicazione)

## Homepage

- [HOMEPAGE_ARCHITECTURE.md](homepage-architecture.md) — architettura homepage
- [homepage-cms-architecture.md](homepage-cms-architecture.md) — architettura CMS della homepage
- [HOMEPAGE_LAYOUT_ARCHITECTURE.md](homepage-layout-architecture.md) — architettura layout homepage
- [HEADERNAV_CMS_ARCHITECTURE.md](headernav-cms-architecture.md) — architettura CMS header/nav
- [footer-architecture.md](footer-architecture.md) — architettura footer
- [architecture-ux-improvements.md](../archive/docs-legacy/root/architecture-ux-improvements.md) — miglioramenti architettura/UX
- [homepage-governance.md](homepage-governance.md) — governance dei contenuti homepage
- [HOMEPAGE_IMPROVEMENT_PLAN.md](../archive/docs-legacy/root/homepage-improvement-plan.md) — piano di miglioramento homepage
- [HOMEPAGE_SPRINT1_SUMMARY.md](../archive/docs-legacy/root/homepage-sprint1-summary.md) — riepilogo sprint 1 homepage
- [homepage-ui-ux-audit.md](../archive/docs-legacy/root/homepage-ui-ux-audit.md) — audit UI/UX homepage
- [HOMEPAGE_SEO.md](homepage-seo.md) — SEO homepage
- [troubleshooting-homepage.md](../archive/docs-legacy/root/troubleshooting-homepage.md) — troubleshooting problemi homepage

## Filament — setup, tabelle, widget

- [filament-4-integration.md](../archive/docs-legacy/root/filament-4-integration.md) — integrazione Filament 4
- [FILAMENT_5_IMPLEMENTATION.md](filament-5-implementation.md) — implementazione Filament 5
- [filament-5-installation-guide.md](../archive/docs-legacy/root/filament-5-installation-guide.md) — guida installazione Filament 5
- [filament-tables-setup.md](../archive/docs-legacy/root/filament-tables-setup.md) — setup tabelle Filament
- [filament-structure-analysis.md](../archive/docs-legacy/root/filament-structure-analysis.md) — analisi struttura Filament
- [filament-views-structure.md](../archive/docs-legacy/root/filament-views-structure.md) — struttura view Filament
- [filament-widget-best-practices.md](../archive/docs-legacy/root/filament-widget-best-practices.md) — best practice widget
- [filament-widget-common-errors.md](../archive/docs-legacy/root/filament-widget-common-errors.md) — errori comuni widget
- [filament-widget-integration.md](../archive/docs-legacy/root/filament-widget-integration.md) — integrazione widget
- [filament-widget-properties.md](../archive/docs-legacy/root/filament-widget-properties.md) — proprieta' widget
- [filament-widget-testing.md](../archive/docs-legacy/root/filament-widget-testing.md) — testing widget
- [FILAMENT_WIDGET_TRANSPARENT_BACKGROUND.md](FILAMENT_WIDGET_TRANSPARENT_BACKGROUND.md) — sfondo trasparente widget

Nota: l'ampio cluster di analisi su login/auth widget Filament (~20 file, versioni
successive della stessa indagine) e' raggruppato in
[Storico / da consolidare](#filament-loginauth-widget-cluster-di-analisi-ripetute).

## Autenticazione

- [auth.md](auth.md) — sistema di autenticazione del tema

Nota: `login-improvements.md` e il cluster filament-login/auth sono in Storico.
`antigravity-auth-success.md` (root, distinto dall'omonimo in `memories/`) e' in Storico.

## Predict / prediction market (root)

- [PREDICT_DETAIL_AGNOSTIC_CONTRACT.md](predict-detail-agnostic-contract.md) — contratto detail page agnostico
- [ORDER_BOOK_MULTI_OUTCOME_CONTRACT.md](order-book-multi-outcome-contract.md) — contratto order book multi-outcome
- [no-predict-specific-pages.md](no-predict-specific-pages.md) — regola: no pagine Predict-specific nel tema
- [no-predict-specific-pages-in-theme.md](../archive/docs-legacy/root/no-predict-specific-pages-in-theme.md) — variante/duplicato della regola precedente (vedi Storico)
- [predict-detail-page-reusable-hero-fix.md](../archive/docs-legacy/root/predict-detail-page-reusable-hero-fix.md) — fix hero riutilizzabile detail page
- [predicts-listing-fix.md](../archive/docs-legacy/root/predicts-listing-fix.md) — fix listing predicts
- [market-detail-trust-ui.md](../archive/docs-legacy/root/market-detail-trust-ui.md) — UI di trust nel market detail
- [kalshi-competitor-analysis.md](../archive/docs-legacy/root/kalshi-competitor-analysis.md) — analisi competitor Kalshi

Approfondimenti dedicati in sottocartelle: [predict/](wiki/predict/README.md) (34 file, indicizzati
nel proprio README) e [kalshi-analysis/](#kalshi-analysis) (vedi sezione Sottocartelle).

## Build, asset pipeline e fix di errori runtime

- [BUILD_PROCESS.md](build-process.md) — processo di build del tema
- [assets-build-workflow.md](assets-build-workflow.md) — workflow build asset
- [theme-workflow.md](theme-workflow.md) — workflow di sviluppo tema
- [publishing.md](../archive/docs-legacy/root/publishing.md) — processo di pubblicazione del tema
- [vite-error.md](../archive/docs-legacy/root/vite-error.md) — errore Vite (generico)
- [vite-manifest-error.md](../archive/docs-legacy/root/vite-manifest-error.md) — errore manifest Vite
- [logo-fix.md](../archive/docs-legacy/root/logo-fix.md) — fix logo
- [svg-icon-error-fix.md](../archive/docs-legacy/root/svg-icon-error-fix.md) — fix errore icone SVG
- [array-offset-null-error.md](../archive/docs-legacy/root/array-offset-null-error.md) — fix errore array offset null
- [codex-error-fix.md](../archive/docs-legacy/root/codex-error-fix.md) — fix errore Codex

Nota: `index-blade-error-fix.md` e `index-blade-errors-and-fixes.md` sono duplicati dello
stesso incidente, vedi Storico.

## Git e gestione conflitti

- [conflict-resolution.md](../archive/docs-legacy/root/conflict-resolution.md) — guida generale risoluzione conflitti
- [merge-conflicts-list.md](../archive/docs-legacy/root/merge-conflicts-list.md) — elenco conflitti di merge affrontati
- [merge-conflicts-resolution.md](../archive/docs-legacy/root/merge-conflicts-resolution.md) — risoluzione dei conflitti elencati

## Prodotto: requisiti

- [prd.md](prd.md) — Product Requirements Document del tema

Nota: esistono due serie parallele di documenti roadmap/strategy/sprint/research/launch
(una generata come set "Modern Tailwind + Vite Theme", una scritta a mano con nomi simili).
Sono raggruppate integralmente in Storico per evitare di scegliere arbitrariamente quale sia
la versione corrente.

## Sottocartelle

- [predict/](wiki/predict/README.md) — 34 file, indice proprio in `predict/README.md`
- [kalshi-analysis/](wiki/kalshi-analysis/analisi.md) — analisi competitor Kalshi:
  [analisi.md](wiki/kalshi-analysis/analisi.md),
  [design-analysis.md](wiki/kalshi-analysis/design-analysis.md),
  [DETAIL_PAGE_ANALYSIS.md](wiki/kalshi-analysis/detail-page-analysis.md),
  [HOMEPAGE_ANALYSIS.md](wiki/kalshi-analysis/homepage-analysis.md)
- [phpstan/](wiki/phpstan/README.md) — governance PHPStan/config immutabile:
  [README.md](wiki/phpstan/README.md) (nota errore Vite manifest),
  [immutable-config-governance.md](wiki/phpstan/immutable-config-governance.md),
  [script-placement-boundary.md](wiki/phpstan/script-placement-boundary.md)
- [prompts/](../archive/docs-legacy/prompts/study.md) — prompt operativi:
  [particles.md](../archive/docs-legacy/prompts/particles.md), [study.md](../archive/docs-legacy/prompts/study.md),
  fixes: [01.md](../archive/docs-legacy/prompts/fixes/01.md), [02.md](../archive/docs-legacy/prompts/fixes/02.md), [03.md](../archive/docs-legacy/prompts/fixes/03.md),
  [predicts_list.md](../archive/docs-legacy/prompts/fixes/predicts-list.md), [predicts_view.md](../archive/docs-legacy/prompts/fixes/predicts-view.md)
- [roadmap/](ROADMAP.md#fonte-docs-roadmap-theme-roadmap-md) — [theme-roadmap.md](ROADMAP.md#fonte-docs-roadmap-theme-roadmap-md) (vedi anche cluster roadmap in Storico)
- [memories/](wiki/memories/theme-asset-pipeline.md) — [theme-asset-pipeline.md](wiki/memories/theme-asset-pipeline.md);
  `antigravity-auth-success.md` duplicato del root, vedi Storico
- [llm-wiki/](wiki/llm-wiki/AGENTS.md) — [AGENTS.md](wiki/llm-wiki/AGENTS.md)
- [i18n/](wiki/i18n/root-boundary.md) — [root-boundary.md](wiki/i18n/root-boundary.md)
- [concepts/](wiki/concepts/xotbase-never-extend-filament.md) — [xotbase-never-extend-filament.md](wiki/concepts/xotbase-never-extend-filament.md)
- [root-txt-files/](../archive/docs-legacy/root-txt-files/untitled-note.md) — [untitled-note.md](../archive/docs-legacy/root-txt-files/untitled-note.md), [untitled-note-continued.md](../archive/docs-legacy/root-txt-files/untitled-note-continued.md) (note datate storiche)
- [wiki/](wiki/index.md#fonte-docs-wiki-index-md) — second brain / wiki LLM (19 file), indice proprio in `wiki/index.md`
- [raw/](wiki/reference/raccolta-funzionalita.md#index-227028dd74) — layer raw immutabile, indice proprio in `raw/index.md`

## Storico / da consolidare

Documenti non cancellati ne' rinominati, ma superati o duplicati da altri file sullo stesso
argomento. Vanno collegati/consolidati in un secondo momento, non rimossi.

### Filament login/auth widget — cluster di analisi ripetute

Circa 20 documenti prodotti in passaggi successivi sulla stessa indagine (login widget
Filament / AuthenticateUser). Da consolidare in un unico documento quando si torna sul tema:

- [filament-auth-analysis.md](../archive/docs-legacy/root/filament-auth-analysis.md)
- [filament-auth-pros-cons.md](../archive/docs-legacy/root/filament-auth-pros-cons.md)
- [filament-authenticates-users-analysis.md](../archive/docs-legacy/root/filament-authenticates-users-analysis.md)
- [filament-authenticates-users-evaluation.md](../archive/docs-legacy/root/filament-authenticates-users-evaluation.md)
- [filament-authenticates-users-impact.md](../archive/docs-legacy/root/filament-authenticates-users-impact.md)
- [filament-authenticates-users-implementation-guide.md](../archive/docs-legacy/root/filament-authenticates-users-implementation-guide.md)
- [filament-authenticates-users-monitoring.md](../archive/docs-legacy/root/filament-authenticates-users-monitoring.md)
- [filament-authenticates-users-technical-deep-dive.md](../archive/docs-legacy/root/filament-authenticates-users-technical-deep-dive.md)
- [filament-laravel-ui-deep-analysis.md](../archive/docs-legacy/root/filament-laravel-ui-deep-analysis.md)
- [filament-laravel-ui-integration.md](../archive/docs-legacy/root/filament-laravel-ui-integration.md)
- [filament-login-analysis.md](../archive/docs-legacy/root/filament-login-analysis.md)
- [filament-login-implementation.md](../archive/docs-legacy/root/filament-login-implementation.md)
- [filament-login-widget-analysis.md](../archive/docs-legacy/root/filament-login-widget-analysis.md)
- [filament-login-widget-code-analysis.md](../archive/docs-legacy/root/filament-login-widget-code-analysis.md)
- [filament-login-widget-deep-analysis.md](../archive/docs-legacy/root/filament-login-widget-deep-analysis.md)
- [filament-login-widget-implementation.md](../archive/docs-legacy/root/filament-login-widget-implementation.md)
- [filament-login-widget-related-files.md](../archive/docs-legacy/root/filament-login-widget-related-files.md)
- [login-filament-widget-error.md](../archive/docs-legacy/root/login-filament-widget-error.md)
- [login-filament-widget-pro-cons.md](../archive/docs-legacy/root/login-filament-widget-pro-cons.md)
- [login-improvements.md](../archive/docs-legacy/root/login-improvements.md)

### Prodotto: roadmap / strategy / sprint / research / launch — due serie parallele

- [roadmap.md](../archive/docs-legacy/root/roadmap.md)
- [ROADMAP.md](ROADMAP.md#fonte-docs-roadmap-md)
- [roadmap-2025.md](../archive/docs-legacy/root/roadmap-2025.md)
- [product_roadmap.md](../archive/docs-legacy/root/product-roadmap.md)
- [strategy.md](../archive/docs-legacy/root/strategy.md)
- [product-strategy.md](product-strategy.md)
- [product_strategy.md](../archive/docs-legacy/root/product_strategy.md)
- [sprint.md](../archive/docs-legacy/root/sprint.md)
- [sprint_planning.md](../archive/docs-legacy/root/sprint-planning.md)
- [research.md](../archive/docs-legacy/root/research.md)
- [user_research.md](../archive/docs-legacy/root/user-research.md)
- [launch.md](../archive/docs-legacy/root/launch.md)
- [product_launch_plan.md](../archive/docs-legacy/root/product-launch-plan.md)

Vedi anche [roadmap/theme-roadmap.md](ROADMAP.md#fonte-docs-roadmap-theme-roadmap-md), ulteriore variante
roadmap in sottocartella.

### Analisi qualita'/redundancy datate (audit puntuali sovrapposti)

- [REDUNDANCY_ANALYSIS.md](../archive/docs-legacy/root/REDUNDANCY_ANALYSIS.md)
- [redundancy-audit.md](../archive/docs-legacy/root/redundancy-audit.md)
- [copilot-redundancy-audit.md](../archive/docs-legacy/root/copilot-redundancy-audit.md)
- [analisi-completa-tema.md](../archive/docs-legacy/root/analisi-completa-tema.md)
- [analisi-metodi-duplicati.md](../archive/docs-legacy/root/analisi-metodi-duplicati.md)
- [dry-kiss-analysis.md](../archive/docs-legacy/root/dry-kiss-analysis.md)
- [code-quality-improvement-report.md](../archive/docs-legacy/root/code-quality-improvement-report.md)
- [code-quality-report.md](../archive/docs-legacy/root/code-quality-report.md)

### Coppie di duplicati puntuali

- [INDEX_BLADE_ERROR_FIX.md](../archive/docs-legacy/root/index-blade-error-fix.md) vs [index-blade-errors-and-fixes.md](../archive/docs-legacy/root/index-blade-errors-and-fixes.md)
- [no-predict-specific-pages.md](no-predict-specific-pages.md) vs [no-predict-specific-pages-in-theme.md](../archive/docs-legacy/root/no-predict-specific-pages-in-theme.md)
- [antigravity-auth-success.md](../archive/docs-legacy/root/antigravity-auth-success.md) (root) vs [memories/antigravity-auth-success.md](../archive/docs-legacy/memories/antigravity-auth-success.md) (contenuto diverso, stesso argomento)

### Duplicati per naming (hyphen/underscore) in `predict/`

Non spostati ne' rinominati: stesso argomento, varianti di nome con trattino/underscore.

- [predict/futuur-analysis.md](../archive/docs-legacy/predict/futuur-analysis.md) vs [predict/futuur-design-analysis.md](../archive/docs-legacy/predict/futuur-design-analysis.md) vs [predict/futuur_design_analysis.md](../archive/docs-legacy/predict/futuur_design_analysis.md)
- [predict/prediki-analysis.md](../archive/docs-legacy/predict/prediki-analysis.md) vs [predict/prediki_analysis.md](../archive/docs-legacy/predict/prediki_analysis.md)
- [predict/prediki-design-analysis.md](../archive/docs-legacy/predict/prediki-design-analysis.md) vs [predict/prediki_design_analysis.md](../archive/docs-legacy/predict/prediki_design_analysis.md)

---

Manutenzione: quando si aggiunge un nuovo `.md` in `docs/`, aggiungere una riga in questo
indice nella sezione tematica pertinente (o in Storico se e' un duplicato di un documento
gia' indicizzato). Non spostare ne' rinominare file esistenti solo per pulizia dell'indice.


## Fonte: docs/readme-en.md {#fonte-docs-readme-en-md}

<!-- sha256:c40b92513bf71f5aef7f10f8bcab31aa128fa57224fab2ac3e3f265c6210b3f6 byte:2007 -->

# 🎯 TwentyOne — English presentation

[![Theme](https://img.shields.io/badge/Theme-TwentyOne-546E7A.svg)](#)
[![Laravel 12](https://img.shields.io/badge/Laravel-12-red.svg)](https://laravel.com/)
[![Filament 5](https://img.shields.io/badge/Filament-5-ffab00.svg)](https://filamentphp.com/)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4+-777BB4.svg)](https://php.net/)
[![PHPStan Level 10](https://img.shields.io/badge/PHPStan-Level%2010-brightgreen.svg)](https://phpstan.org/)
[![PSR-12](https://img.shields.io/badge/Code-PSR--12-blue.svg)](https://www.php-fig.org/psr/psr-12/)
[![Strict Types](https://img.shields.io/badge/PHP-strict__types-1-informational.svg)](#)
[![Laraxot Modules](https://img.shields.io/badge/Architecture-Modular-purple.svg)](#)
[![FixCity Platform](https://img.shields.io/badge/Platform-FixCity-008758.svg)](#)

> **Alternative Laraxot theme.** Filament/Livewire base for secondary scenarios and legacy parity.

---

## Why it exists

Architectural variant and historical reference in the monorepo.

## Superpowers

- Filament layouts and components
- PHPStan/wiki documentation
- Cross-theme reusable patterns
- Xot module integration

## Certifications

| Certification | Status |
|---------------|--------|
| PHPStan level 10 | Project target |
| `declare(strict_types=1)` | On new PHP code |
| Filament 5 + XotBase | Enterprise admin |
| PHPUnit / Pest tests | Module suite |
| Wiki documentation | `docs/` folder |

## Join the team

Explore **theme variants** without losing conventions.

Frontoffice stack: **Tailwind · Alpine · Lit · DaisyUI · Flowbite · Filament v5** — see [STORY-133](../../../docs/stories/STORY-133-frontend-stack-religion-tailwind-alpine-lit.md).

---

## Documentation

| Language | Link |
|----------|------|
| 🇮🇹 Presentation | [../README.md](../README.md) |
| 🇬🇧 Business card | This file |
| 📚 Technical wiki | [./](./) |

---

**Theme** `twentyone` · **Laraxot** · **FixCity Platform** · PHPStan 10 · Filament 5
