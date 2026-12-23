@auth
    @php($walletProfile = auth()->user()?->profile)
    <div>
        @if ($walletProfile instanceof \Modules\Predict\Models\Profile && (string) $walletProfile->user_id === (string) auth()->id())
            @livewire(\Modules\Predict\Filament\Widgets\TransactionTableWidget::class, ['profile' => $walletProfile])
        @else
            <p class="rounded-lg border border-gray-200 p-6 text-center text-gray-600 dark:border-gray-700 dark:text-gray-300">
                {{ __('predict::wallet.no_profile') }}
            </p>
        @endif
    </div>
@endauth
