<?php

declare(strict_types=1);

use Illuminate\View\View;
use Modules\Cms\Http\Middleware\PageSlugMiddleware;
use Modules\Cms\Models\Page;

use function Laravel\Folio\middleware;
use function Laravel\Folio\name;
use function Laravel\Folio\render;

name('page_slug.view');
middleware(PageSlugMiddleware::class);

render(static fn (View $view, string $slug): View => $view->with('page', Page::findUniqueBySlug($slug) ?? abort(404)));
?>
<x-layouts.app :title="(string) $page->title">
    <div class="mx-auto max-w-5xl px-4 pb-20 sm:px-6">
        <h1 class="py-8 text-3xl font-semibold text-gray-900 dark:text-white">{{ $page->title }}</h1>
        <div @class(['grid gap-4 lg:grid-cols-[21.25rem_minmax(0,1fr)]' => !empty($page->sidebar_blocks)])>
            @if(!empty($page->sidebar_blocks))
                <aside class="space-y-6">
                    <x-page side="sidebar" :slug="$page->slug" />
                </aside>
            @endif
            <x-page side="content" :slug="$page->slug" />
        </div>
    </div>
</x-layouts.app>
