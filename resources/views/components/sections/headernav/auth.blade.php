@guest
<div class="hidden lg:block">
    <div class="flex space-x-4">
        <a href="{{route('register')}}" class="grid min-h-11 px-4 py-2 text-sm font-semibold transition rounded-lg text-nowrap ring-2 ring-inset ring-blue-500 place-items-center hover:bg-gray-50 hover:no-underline focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-blue-300">
            <span>{{ __('user::auth.sign-up') }}</span>
        </a>
        <a href="{{route('login')}}" class="grid min-h-11 px-4 py-2 text-sm font-semibold text-white transition bg-blue-600 rounded-lg text-nowrap place-items-center hover:bg-blue-700 hover:no-underline focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-blue-300">
            <span>{{ __('user::auth.login-in.text') }}</span>
        </a>
    </div>
</div>
@endguest