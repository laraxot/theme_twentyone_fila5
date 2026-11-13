{{-- Campanella in alto: notifiche vere (predict.notifications-bell). La versione precedente mostrava
     un messaggio inventato uguale per tutti: simple.blade.php.bak. --}}
@auth
    @livewire('predict.notifications-bell', key('notifications-bell'))
@endauth
