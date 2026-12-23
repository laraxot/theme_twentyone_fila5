<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Modules\Gdpr\Actions\Account\DeleteAccountAction;
use Modules\User\Models\BaseUser;
use function Laravel\Folio\{middleware, name};
use Illuminate\Validation\Rule;
use Livewire\Volt\Component;
use Livewire\Attributes\Locked;

name('profile.edit');
middleware(['auth', 'verified']);

new class extends Component {
    #[Locked]
    public ?BaseUser $user = null;

    public string $first_name = '';

    public string $last_name = '';
    public string $email = '';
    public string $current_password = '';

    public string $new_password = '';
    public string $new_password_confirmation = '';
    public string $delete_confirm_password = '';

    public function mount(): void
    {
        $user = auth()->user();
        if (!$user instanceof BaseUser) {
            throw new \RuntimeException('Authenticated user is not a BaseUser');
        }

        $this->user = $user;
        // Nome e cognome come nella registrazione (prima il campo "name", vuoto per chi si registra dal sito).
        $first = (string) ($user->first_name ?? '');
        $last = (string) ($user->last_name ?? '');
        if ($first === '' && $last === '' && is_string($user->name) && $user->name !== '') {
            [$first, $last] = array_pad(explode(' ', trim($user->name), 2), 2, '');
        }
        $this->first_name = $first;
        $this->last_name = $last;
        $this->email = $user->email;
    }

    public function updateProfile(): void
    {
        abort_unless($this->user && $this->user->is(auth()->user()), 403);
        // Unicità dell'email sul database degli utenti (connessione del modello): prima "unique:users"
        // cercava la tabella nel database principale, dove non esiste, e il salvataggio andava in errore.
        $this->validate([
            'first_name' => 'required|string|min:2|max:100',
            'last_name' => 'required|string|min:2|max:100',
            'email' => ['required', 'email', 'max:255', Rule::unique($this->user::class, 'email')->ignore($this->user->getKey())],
        ]);

        if ($this->user->first_name === $this->first_name && $this->user->last_name === $this->last_name && $this->user->email === $this->email) {
            $this->dispatch('toast', message: __('Nothing to update.'), data: ['position' => 'top-right', 'type' => 'info']);
            return;
        }

        app(\Modules\Predict\Actions\Profile\UpdatePlayerDetailsAction::class)
            ->execute($this->user, $this->first_name, $this->last_name, $this->email);

        $this->dispatch('toast', message: __('Successfully updated profile.'), data: ['position' => 'top-right', 'type' => 'success']);
    }

    public function updatePassword(): void
    {
        try {
            $this->validate([
                'current_password' => ['required', 'current_password'],
                'new_password' => ['required', 'confirmed', 'min:8'],
            ]);
            $user = auth()->user();
            abort_unless($user instanceof BaseUser, 403);
            $user->forceFill(['password' => Hash::make($this->new_password), 'remember_token' => Str::random(60)])->save();
            $this->dispatch('toast', message: __('Successfully updated password.'), data: ['position' => 'top-right', 'type' => 'success']);
        } finally {
            $this->reset(['current_password', 'new_password', 'new_password_confirmation']);
        }
    }

    public function destroy(): \Illuminate\Http\RedirectResponse
    {
        $user = auth()->user();
        abort_unless($user instanceof BaseUser, 403);
        Gate::authorize('deleteOwnAccount', $user);
        try {
            $this->validate(['delete_confirm_password' => ['required', 'current_password']]);
        } finally {
            $this->reset(['delete_confirm_password']);
        }
        app(DeleteAccountAction::class)->execute($user);

        return redirect('/'.app()->getLocale());
    }
};
?>


<x-layouts.app :title="__('pub_theme::headernav.my_data')">
    <div class="mx-auto w-full max-w-3xl px-4 pt-8 sm:px-6">
        <h1 class="text-3xl font-bold tracking-tight text-gray-900 dark:text-white">{{ __('pub_theme::headernav.my_data') }}</h1>
    </div>

    @volt('profile.edit')
        <div class="pb-24 md:pb-10">
            <div class="mx-auto mt-6 max-w-3xl space-y-6 px-4 sm:px-6">

                {{-- Update Profile Section --}}
                <section
                    class="p-4 bg-white shadow sm:p-8 dark:bg-gray-800 sm:rounded-lg dark:bg-gray-900/50 dark:border dark:border-gray-200/10">
                    <div class="max-w-xl">
                        <header>
                            <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">{{ __('pub_theme::profile_page.information.title.title') }}
                            </h2>
                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                                {{ __('pub_theme::profile_page.information.description.description') }}</p>
                        </header>
                        <form wire:submit="updateProfile" class="mt-6 space-y-6">
                            <div class="grid gap-4 sm:grid-cols-2">
                                <x-ui.input :label="__('pub_theme::auth.profile.first_name')" type="text" id="first_name" name="first_name" wire:model="first_name" autocomplete="given-name" />
                                <x-ui.input :label="__('pub_theme::auth.profile.last_name')" type="text" id="last_name" name="last_name" wire:model="last_name" autocomplete="family-name" />
                            </div>
                            <x-ui.input :label="__('pub_theme::auth_pages.fields.email_address.label')" type="email" id="email" name="email"
                                wire:model="email" />
                            <div class="flex items-start">
                                <div>
                                    <x-ui.button type="primary" submit="true">{{ __('pub_theme::profile_page.actions.update.label') }}</x-ui.button>
                                </div>
                            </div>
                        </form>
                    </div>
                </section>
                {{-- End Update Profile Information --}}

                {{-- Update Password Section --}}
                <section
                    class="p-4 bg-white shadow sm:p-8 dark:bg-gray-800 sm:rounded-lg dark:bg-gray-900/50 dark:border dark:border-gray-200/10">
                    <div class="max-w-xl">
                        <header>
                            <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">{{ __('pub_theme::profile_page.password.title.title') }}
                            </h2>
                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                                {{ __('pub_theme::profile_page.password.description.description') }}</p>
                        </header>
                        <form wire:submit="updatePassword" class="mt-6 space-y-6">

                            <x-ui.input :label="__('pub_theme::profile_page.fields.current_password.label')" type="password" id="current_password"
                                name="current_password" wire:model="current_password" />
                            <x-ui.input :label="__('pub_theme::profile_page.fields.new_password.label')" type="password" id="new_password" name="new_password"
                                wire:model="new_password" />
                            <x-ui.input :label="__('pub_theme::profile_page.fields.new_password_confirmation.label')" type="password" id="new_password_confirmation"
                                name="new_password_confirmation" wire:model="new_password_confirmation" />

                            <div class="flex items-start">
                                <div>
                                    <x-ui.button type="primary" submit="true">{{ __('pub_theme::profile_page.actions.update.label') }}</x-ui.button>
                                </div>
                            </div>
                        </form>
                    </div>
                </section>
                {{-- End Update Password Section --}}

                {{-- Assistente AI: token per il server MCP (Modules/Predict/docs/mcp-server.md) --}}
                @livewire('predict.ai-assistant-access')

                <div
                    class="p-4 bg-white shadow sm:p-8 dark:bg-gray-800 sm:rounded-lg dark:bg-gray-900/50 dark:border dark:border-gray-200/10">
                    <div class="max-w-xl">

                        {{-- Delete User Form --}}
                        <section class="space-y-6">
                            <header>
                                <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">{{ __('pub_theme::profile_page.delete.title.title') }}
                                </h2>
                                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                                    {{ __('pub_theme::profile_page.delete.description.description') }}
                                </p>
                            </header>

                            <div class="flex items-start justify-start w-auto text-left">
                                <div>
                                    <x-ui.button type="danger" x-data
                                        @click.prevent="$dispatch('open-modal', 'confirm-user-deletion')">
                                        {{ __('pub_theme::profile_page.delete.open.label') }}
                                    </x-ui.button>
                                </div>
                            </div>

                            <x-ui.modal name="confirm-user-deletion" maxWidth="lg" :show="$errors->userDeletion->isNotEmpty()" focusable>
                                <form wire:submit="destroy" class="p-6">

                                    <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                        {{ __('pub_theme::profile_page.delete.confirm_question.title') }}</h2>
                                    <p class="mt-1 mb-6 text-sm text-gray-600 dark:text-gray-400">
                                        {{ __('pub_theme::profile_page.delete.description.description') }}
                                    </p>

                                    <x-ui.input :label="__('pub_theme::auth_pages.fields.password.label')" type="password" id="delete_confirm_password"
                                        name="delete_confirm_password" wire:model="delete_confirm_password" />

                                    <div class="flex justify-end mt-6">
                                        <div>
                                            <x-ui.button type="secondary" x-on:click="$dispatch('close')">
                                                {{ __('pub_theme::profile_page.actions.cancel.label') }}
                                            </x-ui.button>
                                        </div>

                                        <div class="ml-3">
                                            <x-ui.button type="danger" submit="true">
                                                {{ __('pub_theme::profile_page.delete.confirm.label') }}
                                            </x-ui.button>
                                        </div>
                                    </div>
                                </form>
                            </x-ui.modal>
                        </section>
                        {{-- End Delete User Form --}}

                    </div>
                </div>
            </div>
        </div>
    @endvolt

</x-layouts.app>
