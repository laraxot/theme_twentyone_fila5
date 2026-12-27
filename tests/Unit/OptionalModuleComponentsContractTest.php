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
    private const string PREDICT_GUARD = "Module::isEnabled('Predict')";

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
}
