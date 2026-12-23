@php($email = $email ?? config('mail.reply_to.address') ?? config('mail.from.address'))
<div class="mx-auto w-full max-w-3xl px-4 pb-8 sm:px-6">
    @if (is_string($text ?? null) && $text !== '')
        <p class="mb-4 text-gray-700 dark:text-gray-300">{{ $text }}</p>
    @endif
    @if (is_string($email) && filter_var($email, FILTER_VALIDATE_EMAIL)
        && ! preg_match('/^(?:do[._-]?)?no[._-]?reply(?:\+[^@]*)?@|(?:@|\.)example\.(?:com|org|net)$|\.(?:invalid|test|example|localhost)$/i', $email))
        <a href="mailto:{{ $email }}" class="inline-flex min-h-11 max-w-full items-center gap-2 rounded-lg bg-blue-700 px-5 py-3 font-semibold text-white hover:bg-blue-800">
            <x-filament::icon icon="heroicon-o-envelope" class="size-5 shrink-0" aria-hidden="true" />
            <span class="break-all">{{ $email }}</span>
        </a>
    @else
        <p class="text-gray-700 dark:text-gray-300">{{ __('pub_theme::ui.contact_unavailable') }}</p>
    @endif
</div>
