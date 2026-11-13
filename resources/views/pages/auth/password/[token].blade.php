<?php

use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Livewire\Attributes\Validate;
use Livewire\Volt\Component;

use function Laravel\Folio\name;

name('password.reset');

/*
 * Nuova password dal link ricevuto per email (manuale 2.10). Prima era la pagina del kit "Genesis":
 * logo e testi in inglese, senza intestazione del sito e con il pulsante di conferma invisibile.
 * Regola della password uguale alla registrazione: almeno 8 caratteri.
 */
new class extends Component
{
    #[Validate('required')]
    public string $token = '';

    #[Validate('required|email')]
    public string $email = '';

    #[Validate('required|min:8|same:passwordConfirmation')]
    public string $password = '';

    public string $passwordConfirmation = '';

    public function mount(string $token): void
    {
        $email = request()->query('email', '');
        $this->email = is_string($email) ? $email : '';
        $this->token = $token;
    }

    public function resetPassword(): mixed
    {
        $this->validate();

        $response = Password::broker()->reset(
            ['token' => $this->token, 'email' => $this->email, 'password' => $this->password],
            function ($user, string $password): void {
                $user->password = Hash::make($password);
                $user->setRememberToken(Str::random(60));
                $user->save();

                event(new PasswordReset($user));

                Auth::guard()->login($user);
            },
        );

        if ($response === Password::PASSWORD_RESET) {
            session()->flash('status', __('pub_theme::auth.new_password.done'));

            return redirect(url(app()->getLocale()));
        }

        $this->addError('email', __(is_string($response) ? $response : 'passwords.token'));

        return null;
    }
};

?>

<x-layouts.app :title="__('pub_theme::auth.new_password.title')">
    <div class="flex min-h-[70vh] items-center justify-center px-4 py-12">
        <div class="w-full max-w-md">
            <div class="mb-8 text-center">
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ __('pub_theme::auth.new_password.title') }}</h1>
                <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">{{ __('pub_theme::auth.new_password.subtitle') }}</p>
            </div>

            @volt('auth.password.token')
            <form wire:submit="resetPassword" class="space-y-5 rounded-2xl border border-gray-200 bg-white p-8 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div>
                    <label for="email" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('pub_theme::auth.new_password.email') }}</label>
                    <input id="email" type="email" wire:model="email" autocomplete="email" required
                           class="w-full rounded-lg border border-gray-300 px-3 py-2 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white" />
                    @error('email') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="password" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('pub_theme::auth.new_password.password') }}</label>
                    <input id="password" type="password" wire:model="password" autocomplete="new-password" required minlength="8"
                           aria-describedby="password-hint"
                           class="w-full rounded-lg border border-gray-300 px-3 py-2 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white" />
                    <p id="password-hint" class="mt-1 text-xs text-gray-600 dark:text-gray-400">{{ __('pub_theme::auth.new_password.hint') }}</p>
                    @error('password') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="passwordConfirmation" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('pub_theme::auth.new_password.confirm') }}</label>
                    <input id="passwordConfirmation" type="password" wire:model="passwordConfirmation" autocomplete="new-password" required
                           class="w-full rounded-lg border border-gray-300 px-3 py-2 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white" />
                </div>
                <button type="submit" class="w-full rounded-lg bg-blue-600 px-4 py-2.5 font-semibold text-white hover:bg-blue-700 disabled:opacity-60" wire:loading.attr="disabled">
                    {{ __('pub_theme::auth.new_password.submit') }}
                </button>
            </form>
            @endvolt

            <p class="mt-6 text-center text-sm">
                <a href="{{ route('password.request') }}" class="font-medium text-blue-600 hover:underline dark:text-blue-400">{{ __('pub_theme::auth.new_password.new_link') }}</a>
            </p>
        </div>
    </div>
</x-layouts.app>
