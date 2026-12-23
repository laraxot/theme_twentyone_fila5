<header class="sticky top-0 z-50 bg-white">
	@php
	$pos=collect($blocks)->groupBy('data.position');
	
	@endphp
	<nav aria-label="{{ __('pub_theme::headernav.main') }}" class="px-3 py-3 mx-auto sm:px-6 container-xl">
		<ul class="flex flex-wrap items-center justify-between gap-2 lg:flex-nowrap lg:gap-4">
			<li class="flex items-center gap-3 lg:gap-8">
				@foreach($pos->get('left', []) as $block)
				@php
					try {
					    echo view($block->view, $block->data)->render();
					} catch (\Throwable $e) {
					    // Skip blocks whose optional datasource is not available yet.
					}
				@endphp
				@endforeach
			</li>
			<li class="hidden grow md:block">
				@foreach($pos->get('center', []) as $block)
				@php
					try {
					    echo view($block->view, $block->data)->render();
					} catch (\Throwable $e) {
					    // Skip blocks whose optional datasource is not available yet.
					}
				@endphp
				@endforeach
			</li>
			<li class="flex min-w-0 flex-wrap items-center justify-end gap-1 sm:gap-2 lg:gap-4">
				{{-- {{ \Filament\Support\Facades\FilamentView::renderHook(\Modules\Predict\Enums\Front\TopBarEnum::USER_MENU_BEFORE->value) }}   --}}
				@foreach($pos->get('right', []) as $block)
				@php
					try {
					    echo view($block->view, $block->data)->render();
					} catch (\Throwable $e) {
					    // Skip blocks whose optional datasource is not available yet.
					}
				@endphp
				@endforeach
			</li>
		</ul>
	</nav>
</header>
