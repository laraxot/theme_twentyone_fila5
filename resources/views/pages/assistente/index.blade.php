<?php

declare(strict_types=1);

use function Laravel\Folio\middleware;
use function Laravel\Folio\name;

// Assistente del gioco in pagina (Modules/Predict/app/Livewire/AiChat.php): stessi tool del server MCP.
name('assistente');
middleware(['auth']);
?>
<x-layouts.app :title="__('predict::ai_chat.title')">
    <div class="mx-auto mt-6 max-w-3xl px-4 pb-24 sm:px-6 md:pb-10">
        @livewire('predict.ai-chat')
    </div>
</x-layouts.app>
