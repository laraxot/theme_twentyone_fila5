<?php

declare(strict_types=1);

namespace Themes\TwentyOne\Tests\Unit;

use PHPUnit\Framework\TestCase;

use function Safe\file_get_contents;

final class AuthPageContractTest extends TestCase
{
    public function test_logout_page_requires_confirmation_via_protected_post(): void
    {
        $page = file_get_contents(__DIR__.'/../../resources/views/pages/auth/logout.blade.php');

        self::assertStringContainsString("middleware(['auth'])", $page);
        self::assertStringContainsString('method="POST" action="{{ route(\'logout\') }}"', $page);
        self::assertStringContainsString('@csrf', $page);
        self::assertStringNotContainsString('::logout(', $page);
        self::assertStringNotContainsString('->invalidate(', $page);
    }

    public function test_login_preserves_focus_and_respects_reduced_motion(): void
    {
        $page = file_get_contents(__DIR__.'/../../resources/views/pages/auth/login.blade.php');

        self::assertStringContainsString('prefers-reduced-motion: reduce', $page);
        self::assertStringNotContainsString('outline: none', $page);
        self::assertStringNotContainsString('requestAnimationFrame', $page);
        self::assertFileDoesNotExist(__DIR__.'/../../resources/views/pages/auth/_login-swallows-script.blade.php');
    }
}
