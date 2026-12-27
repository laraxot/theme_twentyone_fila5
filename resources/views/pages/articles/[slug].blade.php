<?php

declare(strict_types=1);

use Illuminate\View\View;
use Modules\Blog\Models\Article;
use Modules\Comment\Filament\Widgets\Commentable\CommentsWidget;

use function Laravel\Folio\name;
use function Laravel\Folio\render;

name('article.view');

render(static fn (View $view, string $slug): View => $view->with('article', Article::query()
    ->where('slug', $slug)
    ->where('published_at', '<=', now())
    ->firstOrFail()));
?>
<x-layouts.app :title="$article->title">
    {{-- Tema condiviso: il modulo Comment c'e' solo in alcuni progetti. x-dynamic-component perche' un tag statico
         si risolve in compilazione e `view:cache` in produzione fallirebbe dove il modulo manca. --}}
    @if ((\Nwidart\Modules\Facades\Module::find('Comment')?->isEnabled() ?? false))
        <x-dynamic-component component="comment::styles" />
    @endif
    <article class="mx-auto max-w-5xl px-4 py-8">
        <div class="flex flex-wrap gap-4 lg:flex-nowrap">
            @include('pub_theme::article.show.content')
            @include('pub_theme::article.show.sidebar')
        </div>
        @if($article->comments)
            @livewire(CommentsWidget::class, ['model' => $article, 'readOnly' => auth()->guest()])
            @guest
                <p class="comments-no-comment-yet">{{ __('comment::txt.log-in-for-comment') }}</p>
            @endguest
        @endif
        @if($article->category)
            <a href="{{ url(app()->getLocale().'/categories/'.$article->category->slug) }}"
               class="inline-flex min-h-11 items-center rounded bg-blue-700 px-4 text-white hover:bg-blue-800">
                {{ $article->category->title }}
            </a>
        @endif
    </article>
</x-layouts.app>
