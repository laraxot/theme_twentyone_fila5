<?php

declare(strict_types=1);

namespace Themes\TwentyOne\Tests\Unit;

use PHPUnit\Framework\TestCase;

use function Safe\file_get_contents;

/**
 * Il tema e' condiviso fra progetti con moduli diversi: layout e barra mobile non possono
 * richiamare componenti o pagine di Predict senza controllare che il modulo sia attivo,
 * altrimenti in un progetto senza Predict ogni pagina va in errore o porta a un 404.
 */
final class OptionalModuleComponentsContractTest extends TestCase
{
    // find()?->isEnabled(): Module::isEnabled() chiama findOrFail e, dove la cartella del modulo manca, lancia
    // "Module [Predict] does not exist!" su ogni pagina (anche la 404).
    private const string PREDICT_GUARD = "Module::find('Predict')?->isEnabled() ?? false";

    /** Moduli che il tema usa solo se presenti: i loro tag statici romperebbero `view:cache` dove mancano. */
    private const array OPTIONAL_MODULES = ['predict', 'comment'];

    public function test_layout_renders_predict_components_only_when_the_module_is_enabled(): void
    {
        $layout = file_get_contents(__DIR__.'/../../resources/views/components/layouts/app.blade.php');

        self::assertStringContainsString(self::PREDICT_GUARD, $layout);
        self::assertSame(2, substr_count($layout, '@if ($predictEnabled)'));
        // Un tag <x-predict::...> si risolve in compilazione, anche dentro un @if falso: va dinamico.
        self::assertStringNotContainsString('<x-predict::', $layout);
        foreach (['component="predict::daily-bonus"', 'component="predict::win-celebration"'] as $component) {
            $position = strpos($layout, $component);
            self::assertNotFalse($position, $component);
            $before = substr($layout, 0, $position);
            self::assertGreaterThan(substr_count($before, '@endif'), substr_count($before, '@if ($predictEnabled)'), $component.' fuori dalla guardia');
        }
    }

    public function test_mobile_tabs_link_predict_pages_only_when_the_module_is_enabled(): void
    {
        $tabs = file_get_contents(__DIR__.'/../../resources/views/layouts/mobile_tabs.blade.php');

        self::assertStringContainsString(self::PREDICT_GUARD, $tabs);
        self::assertLessThan(strpos($tabs, "'/predicts'"), strpos($tabs, self::PREDICT_GUARD));
    }

    public function test_no_view_compiles_a_static_tag_of_an_optional_module(): void
    {
        // `php artisan optimize` (deploy.sh) compila TUTTE le viste del tema: un `<x-predict::...>` statico,
        // anche in una pagina che in Roosko non si apre mai, ferma il rilascio con "Unable to locate a class
        // or view for component".
        $offending = [];
        foreach ($this->views() as $path) {
            $source = file_get_contents($path);
            foreach (self::OPTIONAL_MODULES as $module) {
                if (str_contains($source, '<x-'.$module.'::')) {
                    $offending[] = basename(\dirname($path)).'/'.basename($path).' <x-'.$module.'::';
                }
            }
            if (str_contains($source, 'Module::isEnabled(')) {
                $offending[] = basename(\dirname($path)).'/'.basename($path).' Module::isEnabled(';
            }
        }

        self::assertSame([], $offending);
    }

    /** @return list<string> */
    private function views(): array
    {
        $files = [];
        $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(__DIR__.'/../../resources/views', \FilesystemIterator::SKIP_DOTS));
        foreach ($iterator as $file) {
            if ($file instanceof \SplFileInfo && str_ends_with($file->getFilename(), '.blade.php')) {
                $files[] = $file->getPathname();
            }
        }

        return $files;
    }
}
