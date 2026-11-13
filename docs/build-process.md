---
title: "Build del tema TwentyOne (Vite + Tailwind v4)"
type: runbook
tags: [build, vite, tailwind, symlink, public_html]
created: 2026-09-26
updated: 2026-11-11
qmd: "twentyone build vite tailwind symlink public_html themes manifest"
status: active
---

# Build del tema TwentyOne

Il CSS e il JS del sito si compilano con **Vite** (Tailwind CSS v4) dentro `Themes/TwentyOne/public/`.

## Come arrivano al browser: symlink, niente copia

`public_html/themes/TwentyOne` è un **symlink** a `laravel/Themes/TwentyOne/public`:

```bash
cd laravel && php artisan xot:theme-link --theme=TwentyOne
# = ln -s ../../laravel/Themes/TwentyOne/public public_html/themes/TwentyOne  (relativo)
#   e aggiunge TwentyOne/ e /TwentyOne a public_html/themes/.gitignore
```

`public_html` è la document root del server: **non si cancella mai**. In `public_html/themes/` git versiona solo
il `.gitignore` che elenca i link (`TwentyOne/` per una cartella reale, `/TwentyOne` per il link: git
vede un symlink come un file); `Themes/TwentyOne/public/` (assets e `manifest.json`) è nel repository.
`npm run copy` non serve più (ora stampa solo un promemoria).

## Compilare

```bash
cd laravel/Themes/TwentyOne
npm ci            # la prima volta o quando cambia package-lock.json
npx vite build    # scrive public/assets/app-<hash>.css|js e public/manifest.json
```

Quando cambia l'hash del CSS, il vecchio `public/assets/app-<hash>.css` si rinomina in `.bak`
(regola del repository: mai cancellare) e si fa il commit del nuovo file e di `manifest.json`.

Tailwind genera solo le classi che trova nei file: dopo aver aggiunto classi nuove in una vista
(tema o moduli) **bisogna ricompilare**, altrimenti la classe non ha effetto.

## Verifica

Ogni `/themes/TwentyOne/...` chiesto dalla pagina deve rispondere 200:

```bash
curl -s -o /dev/null -w '%{http_code}\n' http://<dominio>/themes/TwentyOne/$(grep -o 'assets/app-[^"]*\.css' public/manifest.json)
```

## Build vecchie

Ogni build cambia il nome dei file (`app-<hash>.css`, `app-<hash>.js`). Le build non più nel
`public/manifest.json` si rinominano `.bak` (ignorate da git, mai cancellate): il 12/11/2026 erano 27.

```bash
cur=$(grep -o 'app-[A-Za-z0-9_-]*\.css' public/manifest.json)
for f in public/assets/app-*.css; do [ "$(basename $f)" != "$cur" ] && mv "$f" "$f.bak"; done
```

