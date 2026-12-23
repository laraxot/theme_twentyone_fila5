<a class="hidden min-h-11 items-center md:flex space-x-1 text-sm font-semibold text-gray-600 hover:text-blue-600" href="{{ url(app()->getLocale().'/leaderboard') }}">
	<x-heroicon-o-trophy class="size-6" />
	{{-- <span>Leaderboard</span> --}}
	<span>{{ __('pub_theme::headernav.sections.leaderboard.label') }}</span>
</a>