@php
    /*
     * Barra in basso sul telefono. Gli indirizzi sono quelli canonici nella lingua corrente
     * (prima: ?lang=it in coda e /pages/setting, una pagina vuota). Sotto i 640px l'etichetta e'
     * nascosta alla vista ma resta leggibile dai lettori di schermo (sr-only), e il link ha un nome.
     */
    $lang = app()->getLocale();
    // Mercati e classifica sono pagine di Predict: il tema e' condiviso, senza il modulo sarebbero 404.
    $tabs = (\Nwidart\Modules\Facades\Module::find('Predict')?->isEnabled() ?? false) ? [
        ['href' => url($lang.'/predicts'), 'icon' => 'heroicon-o-globe-europe-africa', 'label' => __('pub_theme::headernav.markets')],
        ['href' => url($lang.'/leaderboard'), 'icon' => 'heroicon-o-trophy', 'label' => __('pub_theme::headernav.leaderboard')],
    ] : [];
    $tabs[] = ['href' => route('search'), 'icon' => 'heroicon-o-magnifying-glass', 'label' => __('pub_theme::headernav.search')];
    if (auth()->check()) {
        $tabs[] = ['href' => url($lang.'/pages/profile'), 'icon' => 'heroicon-o-user', 'label' => __('pub_theme::headernav.account')];
    }
@endphp
<nav aria-label="{{ __('pub_theme::headernav.mobile_nav') }}"
    class="mobile-tabs fixed inset-x-0 bottom-0 z-50 flex justify-around gap-2 p-2 px-2 transition-transform duration-500 bg-white border-t border-gray-200 md:hidden dark:bg-gray-900 dark:border-gray-700"
    x-data :class="$store.scrollingup && 'translate-y-full'">
    @foreach ($tabs as $tab)
        @php($current = rtrim(request()->url(), '/') === rtrim(strtok($tab['href'], '?'), '/'))
        <a href="{{ $tab['href'] }}" aria-label="{{ $tab['label'] }}" @if ($current) aria-current="page" @endif
            class="flex min-h-11 w-full flex-col items-center justify-center space-y-1 rounded p-2 hover:bg-gray-50 hover:text-blue-600 dark:hover:bg-gray-800 {{ $current ? 'text-blue-600 dark:text-blue-400' : 'text-gray-600 dark:text-gray-300' }}">
            @svg($tab['icon'], 'size-6', ['aria-hidden' => 'true'])
            <span class="sr-only text-xs sm:not-sr-only">{{ $tab['label'] }}</span>
        </a>
    @endforeach
</nav>
