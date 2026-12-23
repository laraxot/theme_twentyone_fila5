<?php

declare(strict_types=1);

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Livewire\Volt\Component;
use Modules\User\Actions\Auth\ResendEmailVerificationAction;

use function Laravel\Folio\{middleware, name};

middleware(['auth', 'throttle:6,1']);
name('verification.notice');

/*
 * Conferma dell'indirizzo email. Prima: pagina del kit "Genesis" in inglese, e "manda di nuovo il
 * link" lanciava l'evento Verified (come se l'email fosse confermata) senza che lo fosse.
 */
new class extends Component
{
    public bool $sent = false;

    public function resend(): mixed
    {
        $user = auth()->user();
        if (! $user instanceof MustVerifyEmail) {
            return redirect()->route('login');
        }
        // Logica condivisa con gli altri temi: niente invio se l'indirizzo è già confermato.
        if (! app(ResendEmailVerificationAction::class)->execute($user)) {
            return redirect(url(app()->getLocale()));
        }
        $this->sent = true;
        $this->dispatch('resent');

        return null;
    }
};

?>

<x-layouts.app :title="__('pub_theme::auth.verify.title')">
    <div class="flex min-h-[70vh] items-center justify-center px-4 py-12">
        <div class="w-full max-w-md">
            <div class="mb-8 text-center">
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ __('pub_theme::auth.verify.title') }}</h1>
            </div>

            @volt('auth.verify')
            <div class="space-y-5 rounded-2xl border border-gray-200 bg-white p-8 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                @if ($sent)
                    <p class="rounded-lg bg-green-50 p-4 text-sm font-medium text-green-800 dark:bg-green-900/30 dark:text-green-200" role="status">
                        {{ __('pub_theme::auth.verify.sent') }}
                    </p>
                @endif
                <p class="text-sm leading-6 text-gray-700 dark:text-gray-300">{{ __('pub_theme::auth.verify.text') }}</p>
                <button type="button" wire:click="resend" wire:loading.attr="disabled"
                        class="w-full rounded-lg bg-blue-600 px-4 py-2.5 font-semibold text-white hover:bg-blue-700 disabled:opacity-60">
                    {{ __('pub_theme::auth.verify.resend') }}
                </button>
            </div>
            @endvolt

            <form method="POST" action="{{ route('logout') }}" class="mt-6 text-center text-sm">
                @csrf
                <button type="submit" class="font-medium text-blue-600 hover:underline dark:text-blue-400">{{ __('pub_theme::auth.verify.logout') }}</button>
            </form>
        </div>
    </div>
</x-layouts.app>
