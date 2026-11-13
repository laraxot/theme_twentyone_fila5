<?php

use Livewire\Attributes\Validate;
use Livewire\Volt\Component;

use function Laravel\Folio\{middleware, name};

middleware(['auth']);
name('password.confirm');

/*
 * Richiesta di ripetere la password prima di un'operazione delicata. Prima: pagina del kit
 * "Genesis" in inglese, aperta anche da ospite (current_password senza utente).
 */
new class extends Component
{
    #[Validate('required|current_password')]
    public string $password = '';

    public function confirm(): mixed
    {
        $this->validate();

        session()->put('auth.password_confirmed_at', time());

        return redirect()->intended(url(app()->getLocale()));
    }
};

?>

<x-layouts.app :title="__('pub_theme::auth.confirm.title')">
    <div class="flex min-h-[70vh] items-center justify-center px-4 py-12">
        <div class="w-full max-w-md">
            <div class="mb-8 text-center">
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ __('pub_theme::auth.confirm.title') }}</h1>
                <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">{{ __('pub_theme::auth.confirm.subtitle') }}</p>
            </div>

            @volt('auth.password.confirm')
            <form wire:submit="confirm" class="space-y-5 rounded-2xl border border-gray-200 bg-white p-8 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div>
                    <label for="password" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('pub_theme::auth.confirm.password') }}</label>
                    <input id="password" type="password" wire:model="password" autocomplete="current-password" required
                           class="w-full rounded-lg border border-gray-300 px-3 py-2 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white" />
                    @error('password') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="w-full rounded-lg bg-blue-600 px-4 py-2.5 font-semibold text-white hover:bg-blue-700 disabled:opacity-60" wire:loading.attr="disabled">
                    {{ __('pub_theme::auth.confirm.submit') }}
                </button>
            </form>
            @endvolt

            <p class="mt-6 text-center text-sm">
                <a href="{{ route('password.request') }}" class="font-medium text-blue-600 hover:underline dark:text-blue-400">{{ __('pub_theme::auth.confirm.forgot') }}</a>
            </p>
        </div>
    </div>
</x-layouts.app>
