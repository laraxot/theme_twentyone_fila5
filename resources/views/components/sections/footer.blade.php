<footer class="py-8 pb-24 text-white bg-gray-900 md:pb-8 xl:py-16">
    {{-- px: margini laterali (prima sotto i 1152px il testo toccava i bordi); pb-24 su telefono: spazio per la barra in basso --}}
    <div class="container max-w-6xl px-4 mx-auto space-y-6 sm:px-6 lg:px-8">
        @php
            $footerLinks = array_values(array_filter(
                $blocks,
                static fn ($block): bool => str_contains((string) $block->view, 'footer_links')
            ));
            $footerLinksBlock = $footerLinks[0] ?? null;
        @endphp

        <div class="space-y-4">
            <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                <div class="space-y-1">
                    <p class="text-sm font-semibold text-white">{{ config('app.name') }}</p>
                    <p class="max-w-xl text-pretty text-sm text-gray-300">
                        {{ __('pub_theme::ui.footer_tagline') }}
                    </p>
                    <p class="max-w-xl text-pretty text-xs text-gray-300">
                        {{ __('pub_theme::ui.disclaimer') }}
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <div class="grid text-sm font-semibold text-gray-900 bg-white rounded place-items-center size-8" title="{{ __('pub_theme::ui.adults_only') }}">
                        <span aria-hidden="true">18+</span><span class="sr-only">{{ __('pub_theme::ui.adults_only') }}</span>
                    </div>
                </div>
            </div>

            @if ($footerLinksBlock !== null)
                <div class="flex flex-col gap-6 border-t border-white/10 pt-4 md:flex-row md:items-start md:justify-between">
                    @include($footerLinksBlock->view, $footerLinksBlock->data)
                </div>
            @endif
        </div>
    </div>
</footer>
