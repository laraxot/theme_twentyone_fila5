@php($marketId = filter_var($predictId ?? $data['predictId'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]))
@if ($marketId !== false)
    <div class="mt-6">
        @livewire(\Modules\Predict\Filament\Widgets\PlaceBetWidget::class, ['predictId' => $marketId], key('place-bet-'.$marketId))
    </div>
@endif
