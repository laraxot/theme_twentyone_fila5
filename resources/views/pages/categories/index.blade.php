<?php

declare(strict_types=1);

use Modules\Predict\Models\Category;
use Illuminate\View\View;
use function Laravel\Folio\{name, render};

name('categories.index');

render(function (View $view) {
    $categories = Category::tree()->get()->toTree();
    return $view->with('categories', $categories);
});


?>
<x-layouts.app :title="__('pub_theme::categories.title')">
    <div class="container mx-auto max-w-6xl px-6 pt-8">
        <h1 class="text-3xl font-bold tracking-tight text-gray-900 dark:text-white">{{ __('pub_theme::categories.title') }}</h1>
        <p class="mt-2 text-gray-600 dark:text-gray-400">{{ __('pub_theme::categories.subtitle') }}</p>
    </div>
    @foreach($categories as $category)
        <div class="container max-w-6xl p-6 mx-auto space-y-4">
            <a class="flex items-center space-x-2 text-2xl font-semibold"
                href="{{ url(app()->getLocale().'/categories/'.$category->slug) }}"
                >
                {{ $category->title }}
            </a>


            <ul class="flex flex-wrap gap-2">
                @foreach($category->children as $descendant)
                <li>
                    <a
                        href="{{ url(app()->getLocale().'/categories/'.$descendant->slug) }}"
                        class="inline-flex min-h-11 items-center rounded bg-gray-200 px-3 text-gray-900 hover:bg-gray-300">
                        <span>{{ $descendant->title }}</span>
                    </a>
                </li>
                @endforeach
            </ul>
        </div>
    @endforeach
</x-layouts.app>