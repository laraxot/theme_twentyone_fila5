@php
    $record = $getRecord();
    $locale = app()->getLocale();
    $url = url('/'.$locale.'/predicts/'.$record->slug);
    $closedAt = $record->closed_at;
    // stato unico per sito e pannello (GetMarketStateAction)
    $status = app(\Modules\Predict\Actions\Predict\GetMarketStateAction::class)->execute($record);
    $canBet = auth()->check() && $status === 'open';
    // Risposte ordinate dalla più probabile; nella scheda le prime 4, le altre si vedono nel mercato.
    $outcomes = app(\Modules\Predict\Actions\Predict\GetMarketOutcomesAction::class)->execute($record);
    $visibleOutcomes = array_slice($outcomes, 0, 4);
    $hiddenCount = max(0, count($outcomes) - count($visibleOutcomes));
    $betsCount = (int) ($record->count_credit ?? 0);
    $creditsPlayed = (float) ($record->sum_credit ?? 0);
@endphp
<article class="flex h-full flex-col gap-4 p-1">
    <header class="flex flex-wrap items-center gap-x-3 gap-y-1">
        <x-predict.status-badge :status="$status" :with-animation="false" />
        @if ($record->category)
            <span class="text-xs text-gray-600 dark:text-gray-400">{{ $record->getBloodlineCategories() }}</span>
        @endif
    </header>

    <h3 class="text-base font-semibold leading-snug text-gray-900 dark:text-white">
        <a href="{{ $url }}" class="hover:underline focus-visible:ring-2">{{ $record->title }}</a>
    </h3>
    @if ($visibleOutcomes !== [])
        <ul class="flex flex-col gap-2" aria-label="{{ __('predict::predict_card.options') }}">
            @foreach ($visibleOutcomes as $outcome)
                <li>
                    @if ($canBet)
                        <x-dynamic-component component="predict::outcome-row" :title="$outcome['title']" :percentage="$outcome['percentage']" :image="$outcome['image']" :color="$outcome['color']" :winner="$outcome['winner']" :interactive="true"
                            wire:click="mountAction('bet', {{ \Illuminate\Support\Js::from(['predict_id' => $record->getKey(), 'rating_id' => $outcome['id']]) }})"
                            aria-label="{{ __('predict::place_bet.widget.bet_on', ['option' => $outcome['title']]) }}{{ $outcome['percentage'] !== null ? ' — '.number_format($outcome['percentage'], 0, ',', '.').'%' : '' }}" />
                    @else
                        <x-dynamic-component component="predict::outcome-row" :title="$outcome['title']" :percentage="$outcome['percentage']" :image="$outcome['image']" :color="$outcome['color']" :winner="$outcome['winner']" />
                    @endif
                </li>
            @endforeach
        </ul>
        @if ($hiddenCount > 0)
            <a href="{{ $url }}" class="inline-flex min-h-11 items-center text-sm text-blue-700 underline dark:text-blue-300">
                {{ trans_choice('predict::predict_card.more_outcomes', $hiddenCount, ['count' => $hiddenCount]) }}
            </a>
        @endif
    @endif
    <footer class="mt-auto flex flex-col gap-3 border-t border-gray-200 pt-3 dark:border-gray-700">
        <div class="flex flex-wrap justify-between gap-2 text-xs text-gray-600 dark:text-gray-300">
            <span class="tabular-nums">
                {{ trans_choice('predict::predict_card.bets_count', $betsCount, ['count' => number_format($betsCount, 0, ',', '.')]) }}
                · {{ __('predict::predict_card.credits_played', ['credits' => number_format($creditsPlayed, 0, ',', '.')]) }}
            </span>
            @if ($closedAt)
                <time datetime="{{ $closedAt->toDateString() }}">
                    {{ __($closedAt->isPast() ? 'predict::predict_card.closed_on' : 'predict::predict_card.closes_on', ['date' => $closedAt->translatedFormat('j M Y')]) }}
                </time>
            @endif
        </div>
        <a href="{{ $url }}" class="inline-flex min-h-11 items-center justify-center rounded-lg bg-blue-700 px-4 text-sm font-semibold text-white hover:bg-blue-800">
            {{ __('predict::predict_card.open') }}
            <span class="sr-only">{{ $record->title }}</span>
        </a>
    </footer>
    <x-filament-actions::modals />
</article>
