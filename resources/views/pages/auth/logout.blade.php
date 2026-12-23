<?php

declare(strict_types=1);

use function Laravel\Folio\middleware;

middleware(['auth']);
?>
<x-layouts.app :title="__('pub_theme::headernav.logout')">
    <div class="mx-auto max-w-md px-4 py-16 text-center">
        <h1 class="text-2xl font-bold">{{ __('pub_theme::headernav.account') }}</h1>
        <form method="POST" action="{{ route('logout') }}" class="mt-6">
            @csrf
            <button type="submit" class="inline-flex min-h-11 items-center rounded-md bg-indigo-600 px-4 py-2 font-medium text-white hover:bg-indigo-700">
                {{ __('pub_theme::headernav.logout') }}
            </button>
        </form>
        <a href="{{ url(app()->getLocale().'/predicts') }}" class="mt-4 inline-flex min-h-11 items-center underline">
            {{ __('pub_theme::headernav.markets') }}
        </a>
    </div>
</x-layouts.app>
