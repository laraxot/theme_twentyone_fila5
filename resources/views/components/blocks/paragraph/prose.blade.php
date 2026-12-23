<section class="mx-auto w-full max-w-3xl px-4 py-8 sm:px-6">
    @if (is_string($title ?? null) && $title !== '')
        @if (in_array($level ?? 2, [1, '1'], true))
            <h1 class="mb-6 text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl dark:text-white">{{ $title }}</h1>
        @else
            <h2 class="mb-4 text-2xl font-bold text-gray-900 dark:text-white">{{ $title }}</h2>
        @endif
    @endif

    @if (is_string($text ?? null))
        <div class="text-base leading-relaxed text-gray-700 dark:text-gray-300 [&_p]:mb-4 [&_h3]:mb-2 [&_h3]:mt-8 [&_h3]:text-lg [&_h3]:font-semibold [&_ul]:mb-4 [&_ul]:list-disc [&_ul]:pl-6 [&_ol]:mb-4 [&_ol]:list-decimal [&_ol]:pl-6 [&_li]:mb-1 [&_a]:text-blue-700 [&_a]:underline dark:[&_a]:text-blue-300">
            {!! app(\Modules\Cms\Actions\SanitizeHtmlAction::class)->execute($text) !!}
        </div>
    @endif
</section>
