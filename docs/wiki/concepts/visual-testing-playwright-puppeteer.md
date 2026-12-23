---
title: Visual Testing con Playwright e Puppeteer — Tema TwentyOne
type: concept
sources:
  - https://playwright.dev/docs/test-snapshots
  - https://playwright-php.dev/
  - https://www.browserstack.com/guide/playwright-vs-puppeteer
confidence: high
created: 2026-05-04
updated: 2026-12-23
tags: [visual-testing, playwright, puppeteer, e2e, screenshot, laravel, theme, TwentyOne]
related: []
---

# Visual Testing con Playwright e Puppeteer — Tema TwentyOne

## Panoramica

Il testing visivo permette di rilevare regressioni UI nel tema TwentyOne confrontando screenshot di riferimento con screenshot attuali.

## ST-07 — Barra mobile e contrasto

L’intestazione adesiva e la barra mobile coprivano il campo della password corrente e due link raggiunti con Tab. In `resources/css/app.css` lo spazio di scorrimento riservato tiene conto delle due barre e dell’area sicura inferiore. La barra resta visibile quando un suo link riceve il focus. Dopo ogni modifica eseguire `npm run build` nel tema e verificare che `public_html/themes/TwentyOne` punti alla directory `public` del tema. Il foglio GDPR viene pubblicato separatamente da `php artisan filament:assets`.

### Riproduzione

1. Avviare il sito con database di test isolati, sessioni file, un utente di prova e movimento ridotto. Aprire `/it` e `/it/auth/login`, inviare il login da tastiera e attendere `/it/predicts`.
2. Visitare `/it/pages/profile`, `/it/pages/wallet`, `/it/profile/edit`, `/it/search` e `/it/auth/logout`. Verificare il token CSRF e inviare il modulo di logout. La successiva richiesta a `/it/dashboard` deve finire su `/it/auth/login`.
3. Eseguire axe con i tag WCAG 2.0 e 2.1 A/AA e confrontare `scrollWidth` con `innerWidth`. Su home, login, modifica profilo e logout percorrere 32 posizioni Tab. Controllare l’indicatore di focus e almeno un rettangolo visibile di ogni elemento, considerando le righe separate dei link a capo.

### Evidenze e limiti

Chrome 159 con Playwright e axe-core 4.14.1, larghezze 320, 375, 768 e 1440 px, altezza 820 px. Su 32 combinazioni di pagina e larghezza non sono emersi errori HTTP locali, eccezioni JS, overflow orizzontale o violazioni automatiche. Risorse esterne bloccate. Gli script temporanei e i log locali sono in `/tmp/pred-axe/` (`pixeltest`, `reflow`, `center`).

In 20 scansioni axe ha lasciato il contrasto indeterminato per sfondi con immagini e gradienti. Per 274 campioni abbiamo confrontato il rendering con e senza testo usando il 99º percentile del rapporto di contrasto tra i pixel variati. Quattro elementi a 320 px hanno richiesto uno scatto centrato. Le stime superano 4,5 per il testo normale e 3 per quello grande. Questa misura approssima i pixel pieni dei glifi e non garantisce il contrasto minimo lungo tutto il gradiente. Restano da verificare manualmente il contrasto locale, i lettori di schermo e i browser diversi da Chrome.

## Collocazione Test

```
laravel/Themes/TwentyOne/tests/Playwright/
```

## Playwright vs Puppeteer

| Criterio | Playwright | Puppeteer |
|----------|-----------|-----------|
| **Browser** | Chromium, Firefox, WebKit | Chrome/Chromium |
| **Auto-wait** | Integrato | Manuale |
| **Uso consigliato** | Standard progetto | Task Chrome-only |

## Esempio Base

```javascript
// laravel/Themes/TwentyOne/tests/Playwright/visual-regression.spec.js
import { test, expect } from '@playwright/test';

test('TwentyOne theme renders correctly', async ({ page }) => {
    await page.goto('/it/');
    await page.waitForLoadState('networkidle');
    await expect(page).toHaveScreenshot('TwentyOne-homepage.png', {
        maxDiffPixelRatio: 0.02,
        animations: 'disabled'
    });
});
```

## Best Practices

1. **Atomici**: Screenshot di singoli componenti
2. **Stabile**: `maxDiffPixelRatio: 0.02` per tolleranza sub-pixel
3. **Mascherare dinamici**: Usa `mask` per contenuti variabili
4. **Animazioni**: Disabilita con `animations: 'disabled'`
5. **CI/CD**: Esegui in ambiente Docker consistente

## Risorse

- [Playwright Docs](https://playwright.dev/)
