@guest
{{-- Sotto i 1024px "Registrati" resta nel menu ⋮, ma "Accedi" resta visibile: prima sul telefono
     un ospite non vedeva nessun modo di entrare senza aprire il menu. --}}
<div>
	<div class="flex items-center gap-2 lg:gap-4">
		<a href="{{route('register')}}" class="hidden px-4 py-2 text-sm font-semibold transition rounded-lg lg:grid text-nowrap ring-2 ring-inset ring-blue-500 place-items-center hover:bg-gray-50 hover:no-underline">
			<span>{{ __('user::auth.sign-up') }}</span>
		</a>
		<a href="{{route('login')}}" class="grid min-h-11 px-3 py-2 text-sm font-semibold text-white transition bg-blue-600 rounded-lg lg:px-4 text-nowrap place-items-center hover:bg-blue-700 hover:no-underline">
			<span>{{ __('user::auth.login-in.text') }}</span>
		</a>
	</div>
</div>
@endguest
<div>
	<button type="button" aria-expanded="false" aria-controls="dropdown-about" aria-label="{{ __('pub_theme::headernav.user_menu.label') }}" data-dropdown-toggle="dropdown-about" class="relative grid bg-gray-100 rounded-full size-11 overflow-clip hover:bg-gray-50 place-items-center">
		@auth
		@php($photo = isset($profile) && method_exists($profile, 'getFirstMediaUrl') ? $profile->getFirstMediaUrl('photo_profile') : '')
        @if (filled($photo))
            <img class="absolute inset-0 h-full w-full object-cover" src="{{ $photo }}" alt="">
        @else
            <x-heroicon-o-user class="size-6" aria-hidden="true" />
        @endif
		@else
		<x-heroicon-o-ellipsis-vertical class="size-6 z-10" />
		@endauth
	</button>
	<div id="dropdown-about" class="absolute z-20 hidden p-2 w-[160px] overflow-hidden text-sm border border-white rounded-lg bg-gray-50/85 backdrop-blur">
		<ul>
			@auth
			<li>
				<a href="{{ url(app()->getLocale().'/pages/wallet') }}" class="flex items-center p-2 space-x-2 transition-colors rounded hover:text-blue-500 hover:bg-white">
					<x-heroicon-o-wallet class="size-6" />
					<span>{{ __('pub_theme::market_common.auth.wallet.label') }}</span>
				</a>
			</li>
			<li>
				<a href="{{ url(app()->getLocale().'/pages/profile') }}" class="flex items-center p-2 space-x-2 transition-colors rounded hover:text-blue-500 hover:bg-white">
					<x-heroicon-o-user-circle class="size-6" />
					<span>{{ __('pub_theme::market_common.auth.profile.label') }}</span>
                </a>
            </li>
            <li>
                <a href="{{ url(app()->getLocale().'/profile/edit') }}" class="flex items-center gap-2 rounded p-2 hover:bg-white">
                    <x-heroicon-o-cog-6-tooth class="size-6" aria-hidden="true" />
                    <span>{{ __('pub_theme::headernav.my_data') }}</span>
				</a>
			</li>
			<li>
				<a href="{{ url(app()->getLocale().'/assistente') }}" class="flex items-center p-2 space-x-2 transition-colors rounded hover:text-blue-500 hover:bg-white">
					<x-heroicon-o-chat-bubble-left-right class="size-6" />
					<span>{{ __('pub_theme::headernav.assistant') }}</span>
				</a>
			</li>
			@else
			<li class="block lg:hidden">
				<a href="{{route('register')}}" class="flex items-center p-2 space-x-2 text-blue-500 transition-colors rounded hover:text-blue-600 hover:bg-white">
					<span>{{ __('pub_theme::market_common.auth.sign_up.label') }}</span>
				</a>
			</li>
			@endauth

			@foreach($_theme->getMenu('user_menu') as $menu)
			<li>
				<a href="{{ $_theme->getMenuUrl($menu) }}"
					class="flex items-center p-2 space-x-2 transition-colors rounded hover:text-blue-500 hover:bg-white">
					@svg($menu['icon'], 'size-6')
					<span>{{ $menu['title'] }}</span>
				</a>
			</li>
			@endforeach

			@auth
			<li>
				<form action="{{ route('logout') }}" method="post"> @csrf
					<button type="submit" class="flex items-center w-full p-2 space-x-2 text-red-500 rounded hover:text-red-600 hover:bg-white">
						<x-heroicon-o-power class="size-6" />
						<span>{{ __('pub_theme::market_common.auth.logout.label') }}</span>
					</button>
				</form>
			</li>
			@endauth
		</ul>
	</div>
</div>
