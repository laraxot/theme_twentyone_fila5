<p align="center">
  <strong>TwentyOne</strong><br>
  <sub>Tema front-office Laravel/Folio con integrazione Filament, pensato come variante autonoma del catalogo temi</sub>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-%3E%3D8.3-777BB4?logo=php&logoColor=white" alt="PHP >= 8.3">
  <img src="https://img.shields.io/badge/Laravel-11%2B-FF2D20?logo=laravel&logoColor=white" alt="Laravel 11+">
  <img src="https://img.shields.io/badge/Filament-3-ffab00" alt="Filament 3">
  <img src="https://img.shields.io/badge/license-MIT-yellow.svg" alt="MIT">
  <img src="https://img.shields.io/badge/PRs-welcome-brightgreen.svg" alt="PRs welcome">
</p>

**TwentyOne** è un pacchetto Composer autonomo (`laraxot/theme_twentyone_fila5`) che fornisce un tema front-office per applicazioni Laravel basate su pagine Folio e Blade, con integrazione Filament per le parti admin. È una variante tematica indipendente: l'applicazione ospitante fornisce contenuti, configurazione e integrazioni di dominio.

## Cosa fa

- **Tema front-office Laravel**: pagine Blade/Folio (incluso lo shell dinamico `[container0]`), layout di header/footer e componenti riutilizzabili.
- **Integrazione Filament**: dipendenze `filament/filament`, `filament/tables` e `filament/forms` per le superfici admin dell'applicazione ospitante.
- **Internazionale**: cataloghi di traduzione multipli sotto `lang/` (tra cui `it`, `en`, `de`, `es`).
- **Asset Vite**: build degli asset in `public/` del pacchetto (`npm run build`, `npm run dev` per il watch).
- **Documentazione estesa**: guida tecnica, indice per argomento e decisioni architetturali in `docs/`.

## Installazione

Il tema è installato come dipendenza Composer nell'applicazione ospitante:

```bash
composer require laraxot/theme_twentyone_fila5
```

Poi si attiva il tema nella configurazione dell'applicazione e si compilano gli asset:

```bash
npm install
npm run build   # output in public/
npm run dev     # watch durante lo sviluppo
```

## Storia del pacchetto

TwentyOne è una variante tematica del catalogo Laraxot, mantenuta come pacchetto autonomo e separato dai temi Sixteen e Civic. Non è una dipendenza degli altri temi: ogni applicazione ospitante sceglie il tema che preferisce.

## Documentazione

- [Guida tecnica del tema](docs/README.md)
- [Indice della documentazione](docs/index.md)
- [Panoramica in inglese](docs/readme-en.md)
- [Decisioni architetturali (ADR)](docs/adr/README.md)
- [Contratti](docs/contracts/README.md)

## Sviluppo e contributi

- Lavoro sul branch **`dev`**; i commit seguono [Conventional Commits](https://www.conventionalcommits.org/) e citano sempre il numero dell'issue GitHub (`#N`) nel titolo o nel corpo.
- Le modifiche vanno verificate con i test del tema nel contesto dell'applicazione ospitante (`tests/` usa Orchestra Testbench).
- Le pull request sono benvenute.

**Licenza:** [MIT](LICENSE)
