<?php
use function Laravel\Folio\{name};

name('404');

/*
 * Pagina 404 nella lingua del sito (prima era sempre in italiano, anche su /en/…) con link
 * nella lingua corrente. Le animazioni rispettano "riduci movimento" del sistema.
 */
?>
@php($l = app()->getLocale())
<x-layouts.app :title="__('pub_theme::404.title')" :description="__('pub_theme::404.meta')">
    {{-- Livewire inietta automaticamente Alpine solo nelle risposte HTTP 200. --}}
    @push('scripts')
        @livewireScripts
    @endpush

    <div class="flex min-h-[80vh] items-center justify-center bg-gradient-to-br from-slate-950 via-emerald-950 to-slate-900 px-4 py-16">
        <div class="mx-auto max-w-2xl text-center">
            <div class="relative mb-8" aria-hidden="true">
                <div class="mb-4 text-8xl font-black text-emerald-400 motion-safe:animate-pulse md:text-9xl">
                    4<span class="inline-block motion-safe:animate-bounce">0</span>4
                </div>
            </div>

            <h1 class="mb-6 text-4xl font-bold text-white md:text-5xl">{{ __('pub_theme::404.title') }}</h1>
            <p class="mx-auto mb-8 max-w-lg text-xl text-slate-300">{{ __('pub_theme::404.text') }}</p>

            <div class="flex flex-col items-center justify-center gap-4 sm:flex-row">
                <a href="{{ url($l) }}" class="min-h-11 rounded-2xl bg-emerald-500 px-8 py-4 text-lg font-bold text-slate-950 hover:bg-emerald-400">
                    {{ __('pub_theme::404.home') }}
                </a>
                <button type="button" onclick="history.back()"
                        class="min-h-11 rounded-2xl border-2 border-white/30 px-8 py-4 text-lg font-bold text-white hover:border-white/60 hover:bg-white/10">
                    {{ __('pub_theme::404.back') }}
                </button>
            </div>

            <nav class="mt-12 text-slate-300" aria-label="{{ __('pub_theme::404.suggest') }}">
                <p class="mb-4">{{ __('pub_theme::404.suggest') }}</p>
                <div class="flex flex-wrap justify-center gap-4 text-sm">
                    <a href="{{ url($l.'/predicts') }}" class="text-emerald-300 underline hover:text-emerald-200">{{ __('pub_theme::404.markets') }}</a>
                    <a href="{{ url($l.'/categories') }}" class="text-emerald-300 underline hover:text-emerald-200">{{ __('pub_theme::404.categories') }}</a>
                    <a href="{{ url($l.'/search') }}" class="text-emerald-300 underline hover:text-emerald-200">{{ __('pub_theme::404.search') }}</a>
                    <a href="{{ url($l.'/how-it-works') }}" class="text-emerald-300 underline hover:text-emerald-200">{{ __('pub_theme::404.how') }}</a>
                    <a href="{{ url($l.'/contact') }}" class="text-emerald-300 underline hover:text-emerald-200">{{ __('pub_theme::404.contact') }}</a>
                </div>
            </nav>

            <div class="mt-16 text-center">
                <div class="mb-4 text-6xl" aria-hidden="true">🔮</div>
                <p class="font-medium text-emerald-300">{{ __('pub_theme::404.fun') }}</p>
            </div>
        </div>
    </div>
</x-layouts.app>
