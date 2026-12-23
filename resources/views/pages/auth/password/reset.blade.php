<?php

use Illuminate\Support\Facades\Password;
use function Laravel\Folio\name;
use Livewire\Volt\Component;
use Livewire\Attributes\Validate;

name('password.request');

new class extends Component
{
    #[Validate('required|email')]
    public $email = null;

    public $emailSentMessage = false;

    public function sendResetPasswordLink()
    {
        $this->validate();

        $response = Password::broker()->sendResetLink(['email' => $this->email]);

        // Stessa risposta se l'email è registrata o no: altrimenti chiunque potrebbe scoprire chi è iscritto.
        // Restano visibili solo gli errori utili (es. "attendi prima di riprovare").
        if ($response === Password::RESET_LINK_SENT || $response === Password::INVALID_USER) {
            $this->emailSentMessage = __('pub_theme::auth.reset.sent');

            return;
        }

        $this->addError('email', trans($response));
    }
};

?>

<x-layouts.app :title="__('pub_theme::auth.reset.title')">
    <div class="flex min-h-[70vh] items-center justify-center px-4 py-12">
        <div class="w-full max-w-md">
            <div class="mb-8 text-center">
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ __('pub_theme::auth.reset.title') }}</h1>
                <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">{{ __('pub_theme::auth.reset.subtitle') }}</p>
            </div>
            @volt('auth.password.reset')
            <div class="rounded-2xl border bg-white p-5 shadow-sm dark:bg-gray-800 sm:p-8">
                @if ($emailSentMessage)
                    <p role="status" class="rounded-lg bg-green-50 p-4 text-green-800">{{ $emailSentMessage }}</p>
                @else
                    <form wire:submit="sendResetPasswordLink" class="space-y-5">
                        <label for="email" class="block text-gray-800 dark:text-gray-100">{{ __('pub_theme::auth.reset.email') }}</label>
                        <input id="email" type="email" wire:model="email" autocomplete="email" required
                               @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                               class="w-full rounded-lg border px-3 py-2 text-gray-900 focus:ring-2 focus:ring-blue-600">
                        @error('email') <p role="alert" id="email-error" class="text-red-700 dark:text-red-300">{{ $message }}</p> @enderror
                        <button type="submit" class="w-full rounded-lg bg-blue-700 px-4 py-3 font-semibold text-white hover:bg-blue-800" wire:loading.attr="disabled">
                            {{ __('pub_theme::auth.reset.submit') }}
                        </button>
                    </form>
                @endif
            </div>
            @endvolt
            <p class="mt-6 text-center">
                <a href="{{ route('login') }}" class="font-medium text-blue-700 underline dark:text-blue-300">{{ __('pub_theme::auth.reset.back') }}</a>
            </p>
        </div>
    </div>
</x-layouts.app>
