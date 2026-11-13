<?php

declare(strict_types=1);

use function Laravel\Folio\{middleware, name, render};

name('dashboard');
middleware(['auth']);

/*
 * L'area personale del giocatore è il Profilo (/{lingua}/pages/profile). Questa pagina del kit
 * "Genesis" (copia in index.blade.php.bak) andava in errore 500 per un'icona inesistente; il nome
 * di rotta 'dashboard' resta perché lo usano alcuni redirect dopo l'accesso o la registrazione.
 */
render(static fn () => redirect(url(app()->getLocale().'/pages/profile')));
?>
