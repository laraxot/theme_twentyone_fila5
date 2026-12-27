@props(['title' => null, 'description' => null, 'image' => null, 'type' => null, 'locales' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
	{{-- title/description: facoltativi, per le pagine di un oggetto (es. mercato) → <title>, og:*, twitter:*. locales: lingue in cui l'oggetto e' tradotto (le altre noindex). --}}
	<x-cms::head :title="$title" :description="$description" :image="$image" :image-alt="$title" :type="$type" :locales="$locales" />
	<body class="antialiased">
        <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:z-[100] focus:bg-white focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-gray-900 dark:focus:bg-gray-900 dark:focus:text-white">
            {{ __('pub_theme::ui.skip_to_content') }}
        </a>
        {{-- Il tema e' condiviso: i componenti di Predict solo dove il modulo e' attivo. x-dynamic-component perche' i tag dei
             componenti si risolvono gia' in compilazione, anche dentro un @if falso, e la pagina andrebbe in errore. --}}
        @php($predictEnabled = (\Nwidart\Modules\Facades\Module::find('Predict')?->isEnabled() ?? false))
        @if ($predictEnabled)
            @auth
                <x-dynamic-component component="predict::daily-bonus" />
            @endauth
        @endif
        <x-section slug="header" />
        <main id="main-content" tabindex="-1">
            {{ $slot }}
        </main>
        <x-section slug="footer" />
        @if ($predictEnabled)
            @auth
                <x-dynamic-component component="predict::win-celebration" />
            @endauth
        @endif
        @include('pub_theme::layouts.mobile_tabs')
        <x-cms::foot />
    </body>
</html>
