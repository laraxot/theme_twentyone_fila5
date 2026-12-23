<?php

declare(strict_types=1);

use Livewire\Volt\Component;
use Modules\User\Actions\Socialite\ProcessCallbackAction;

use function Laravel\Folio\name;

name('oauth.callback');

new class extends Component {
    public function mount(string $provider): void
    {
        if (! in_array($provider, ['google', 'microsoft', 'github'], true)) {
            abort(404);
        }

        $lang = request()->route('lang');
        $response = app(ProcessCallbackAction::class)->execute(
            is_string($lang) ? $lang : (string) app()->getLocale(),
            $provider,
        );

        $this->redirect($response->getTargetUrl());
    }
};
?>

{{-- Redirect-only Folio+Volt callback: la logica OAuth sta in Modules/User, TwentyOne fornisce solo la rotta `oauth.callback` (come Sixteen e Two). Senza, la pagina «Accesso con i social» del pannello dava 500. --}}
@volt('auth.login.oauth-callback')
    <div aria-hidden="true"></div>
@endvolt
