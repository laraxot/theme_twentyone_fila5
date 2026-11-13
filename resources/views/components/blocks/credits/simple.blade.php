{{-- Saldo crediti nella barra in alto: componente Livewire predict.header-credits, che si aggiorna
     appena si conferma una scommessa (prima solo cambiando pagina). --}}
@auth
    @livewire('predict.header-credits', key('header-credits'))
@endauth
