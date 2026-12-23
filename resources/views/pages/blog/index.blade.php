<?php

declare(strict_types=1);

use Illuminate\View\View;
use Modules\Blog\Models\Article;
use Modules\Predict\Models\Predict;

use function Laravel\Folio\name;
use function Laravel\Folio\render;

name('blog.index');

render(static fn (View $view): View => $view->with('posts', Article::query()
    ->where(static fn ($query) => $query->whereNull('type')->orWhere('type', '!=', Predict::class))
    ->where('published_at', '<=', now())
    ->latest('published_at')
    ->paginate(12)));
?>
<x-layouts.app :title="__('pub_theme::blog.title')">
    <div class="mx-auto w-full max-w-4xl px-4 py-10 sm:px-6">
        <h1 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl dark:text-white">{{ __('pub_theme::blog.title') }}</h1>
        <p class="mt-2 text-gray-600 dark:text-gray-400">{{ __('pub_theme::blog.subtitle') }}</p>

        <div class="mt-8 space-y-6">
            @forelse ($posts as $post)
                <article class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ $post->published_at?->translatedFormat('j F Y') }}</p>
                    <h2 class="mt-1 text-xl font-semibold text-gray-900 dark:text-white">
                        <a href="{{ url(app()->getLocale().'/articles/'.$post->slug) }}" class="hover:underline">{{ $post->title }}</a>
                    </h2>
                    @if (filled($post->description))
                        <p class="mt-2 text-gray-700 dark:text-gray-300">{{ \Illuminate\Support\Str::limit(strip_tags((string) $post->description), 220) }}</p>
                    @endif
                </article>
            @empty
                <div class="rounded-xl border border-dashed p-6 text-center">
                    <p>{{ __('pub_theme::blog.empty') }}</p>
                    <a class="inline-flex min-h-11 items-center text-blue-700 underline dark:text-blue-300" href="{{ url(app()->getLocale().'/predicts') }}">{{ __('pub_theme::blog.go_to_markets') }}</a>
                </div>
            @endforelse
        </div>
        {{ $posts->links() }}
    </div>
</x-layouts.app>
