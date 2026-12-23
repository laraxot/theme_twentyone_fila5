@php
    $record = $record ?? $predict ?? $item ?? $article
        ?? $data['record'] ?? $data['predict'] ?? $data['item'] ?? $data['article'] ?? null;
@endphp

@if ($record instanceof \Modules\Predict\Models\Predict)
@php
    $locale = app()->getLocale();
    $pick = static fn ($value): string => is_array($value) ? (string) ($value[$locale] ?? $value['it'] ?? $value['en'] ?? reset($value) ?? '') : (string) $value;
    $title = $pick($record->title ?? '');
    $description = $pick($record->description ?? '');
    // Chiusura delle scommesse = closed_at (lo stesso controllo di PlaceBetAction); ends_at è la fine
    // dell'evento e prima faceva scrivere "chiudono tra 4 settimane" su mercati già chiusi.
    $closesAt = $record->closed_at ?? $record->ends_at ?? null;
    $closesAt = $closesAt ? \Carbon\Carbon::parse($closesAt) : null;
    $settledAt = $record->resolved_at ? \Carbon\Carbon::parse($record->resolved_at) : null;
    // Stato reale del mercato (prima il badge diceva sempre "Active"; un mercato annullato risultava "Risolto").
    $status = app(\Modules\Predict\Actions\Predict\GetMarketStateAction::class)->execute($record);
    [$timeKey, $timeAt] = match ($status) {
        'resolved' => ['predict::market.detail.resolved_on', $settledAt],
        'cancelled' => ['predict::market.detail.cancelled_on', $settledAt],
        default => [$closesAt?->isPast() ? 'predict::market.detail.closed_on' : 'predict::market.detail.closes', $closesAt],
    };
@endphp
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
    <div class="px-6 py-5">
        <a class="inline-flex min-h-11 items-center gap-1 text-sm text-blue-700 underline dark:text-blue-300" href="{{ url($locale.'/predicts') }}">
            <span aria-hidden="true">&larr;</span>{{ __('predict::market.detail.back') }}
        </a>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $title }}</h1>
        @if($description !== '')
            <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">{{ Str::limit(strip_tags($description), 200) }}</p>
        @endif
        <div class="mt-4 flex flex-wrap gap-2">
            <x-predict.status-badge :status="$status" />
            @if(is_numeric($record->volume_24h))
                <span class="rounded-full bg-blue-100 px-3 py-1 text-sm font-medium text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                    {{ __('predict::market.detail.volume_24h', ['value' => number_format((float) $record->volume_24h, 0, ',', '.')]) }}
                </span>
            @endif
        </div>

        @if($timeAt)
            <p class="mt-3 flex items-center text-sm text-gray-600 dark:text-gray-400">
                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                </svg>
                {{ __($timeKey, ['when' => $timeAt->diffForHumans(), 'date' => $timeAt->translatedFormat('j F Y')]) }}
            </p>
        @endif
    </div>
</div>
@else
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden p-6">
    <p class="text-gray-500 dark:text-gray-400 text-center">{{ __('pub_theme::market_common.errors.market_not_found.message') }}</p>
</div>
@endif
