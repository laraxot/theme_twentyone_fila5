<?php

declare(strict_types=1);

use Livewire\Volt\Component;
use Modules\Cms\Actions\ResolvePageAction;
use Modules\Cms\Http\Middleware\PageSlugMiddleware;
use Modules\Cms\Models\Page;

use function Laravel\Folio\middleware;
use function Laravel\Folio\name;

name('container0.view');
middleware(PageSlugMiddleware::class);

new class extends Component
{
    public string $container0 = '';

    public string $slug0 = '';

    public string $pageSlug = '';

    /** @var array<string, mixed> */
    public array $data = [];

    public function mount(string $container0, string $slug0 = ''): void
    {
        $this->container0 = $container0;
        $this->slug0 = $slug0;

        $resolved = app(ResolvePageAction::class)->execute($container0, $slug0);

        $this->pageSlug = $resolved->pageSlug;

        // Pagina inesistente o oggetto non trovato (es. /predicts/titolo-sbagliato): 404 vero.
        // Prima usciva una pagina vuota o "Mercato non trovato." con stato 200.
        if (Page::findUniqueBySlug($resolved->pageSlug) === null
            || ($resolved->item === null && $resolved->pageSlug === $container0.'.view')) {
            abort(404);
        }

        $item = $resolved->item;

        // Item mancante su vista dinamica '.view' o pagina CMS inesistente: 404, mai pagina vuota.
        $isMissingView = $item === null
            && (str_ends_with($this->pageSlug, '.view') || ! Page::where('slug', $this->pageSlug)->exists());
        if ($isMissingView) {
            abort(404);
        }

        $item = $resolved->item;
        $predictId = is_object($item) && isset($item->id) ? $item->id : null;

        $this->data = [
            'container0' => $container0,
            'slug0' => $slug0,
            'slug' => $slug0,
            'item' => $item,
            'predictId' => $predictId,
        ];
    }
};
?>
@php
    // Titolo e descrizione della scheda/anteprima social: quelli dell'oggetto (es. il mercato),
    // non il titolo generico della pagina CMS. Prima ogni mercato condivisa usciva come "Predict".
    $seoItem = app(\Modules\Cms\Actions\ResolvePageAction::class)->execute((string) ($container0 ?? ''), (string) ($slug0 ?? ''))->item;
    $seoTitle = is_object($seoItem) && is_string($seoItem->title ?? null) ? $seoItem->title : null;
    $seoDescription = is_object($seoItem) && is_string($seoItem->description ?? null)
        ? \Illuminate\Support\Str::limit(trim(strip_tags($seoItem->description)), 160)
        : null;
    // Mercato: le probabilita' di adesso (cio' che chi cerca la domanda vuole sapere), non il regolamento
    if ($seoItem instanceof \Modules\Predict\Models\Predict) {
        $seoDescription = app(\Modules\Predict\Actions\Seo\BuildMarketMetaDescriptionAction::class)->execute($seoItem, app()->getLocale()) ?? $seoDescription;
    }
    // Sommario nella lingua della pagina per articolo del risultato e report settimanale
    if ($seoItem instanceof \Modules\Predict\Models\ResultArticle || $seoItem instanceof \Modules\Predict\Models\ReportArticle) {
        $seoDescription = \Illuminate\Support\Str::limit($seoItem->localizedExcerpt(app()->getLocale()), 160) ?: $seoDescription;
    }
    // Anteprima social della pagina (mercato, articolo, report), la stessa dei dati strutturati; senza, quella del sito
    $seoImage = app(\Modules\Predict\Actions\Seo\ResolveShareImageAction::class)->execute($seoItem);
@endphp

@php
    // lingue in cui il mercato/articolo e' tradotto: nelle altre la pagina mostra l'italiano e non va indicizzata
    $seoLocales = app(\Modules\Cms\Actions\Head\ResolveTranslatedLocalesAction::class)->execute($seoItem);
@endphp
<x-layouts.app :title="$seoTitle" :description="$seoDescription" :image="$seoImage" :type="$seoItem instanceof \Modules\Predict\Models\ResultArticle || $seoItem instanceof \Modules\Predict\Models\ReportArticle ? 'article' : null" :locales="$seoLocales">
    @volt('container0.view')
    {{-- Larghezza massima e margini laterali: prima le schede toccavano i bordi della finestra. --}}
    <div class="page-content content mx-auto w-full max-w-6xl px-4 pb-24 pt-6 sm:px-6 md:pb-10 lg:px-8" data-slug="{{ $pageSlug }}" data-side="content">
        <x-page side="content" :slug="$pageSlug" :data="$data" />
    </div>
    @endvolt
</x-layouts.app>
