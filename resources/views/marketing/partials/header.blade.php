<header id="site-nav" x-data="{ open: false }" class="fixed inset-x-0 top-0 z-50 transition-all duration-300">
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5" aria-label="{{ config('site.brand') }} inicio">
            <span class="grid h-9 w-9 place-items-center rounded-[13px] rounded-bl-[4px] bg-[#d9f99d] text-[#04121d] shadow-[0_8px_18px_rgba(217,249,157,.35)]">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" class="h-5 w-5"><path d="M12 5v14M5 12h14"/></svg>
            </span>
            <span class="text-[15px] font-bold uppercase tracking-[.08em] text-white">{{ config('site.brand') }}</span>
        </a>

        <nav class="hidden items-center gap-7 text-[13px] font-medium text-[#93a8b7] lg:flex" aria-label="Navegación principal">
            @foreach (config('site.nav') as $item)
                <a href="{{ route($item['route']) }}" class="transition-colors hover:text-[#22d3ee]">{{ $item['label'] }}</a>
            @endforeach
        </nav>

        <div class="hidden items-center gap-3 lg:flex">
            <a href="{{ route('login') }}" class="btn btn-ghost !px-5 !py-2.5 text-[13px]">Ingresar</a>
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-coral !px-5 !py-2.5 text-[13px]">Mi negocio <span aria-hidden="true">&rarr;</span></a>
            @else
                <a href="{{ route('catalogo.index') }}" class="btn btn-coral !px-5 !py-2.5 text-[13px]">Ver catálogo</a>
            @endauth
        </div>

        <button @click="open = !open" class="grid h-10 w-10 place-items-center rounded-lg border border-white/20 text-white lg:hidden" aria-label="Abrir menú">
            <svg x-show="!open" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" class="h-5 w-5"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
            <svg x-show="open" x-cloak viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" class="h-5 w-5"><path d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    <div x-cloak x-show="open" @click.outside="open = false" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="mx-4 rounded-2xl border border-white/10 bg-[#0a1f31]/95 p-4 shadow-xl backdrop-blur lg:hidden">
        <nav class="flex flex-col gap-1 text-[14px] font-semibold text-white">
            @foreach (config('site.nav') as $item)
                <a href="{{ route($item['route']) }}" class="rounded-lg px-3 py-2.5 hover:bg-white/10">{{ $item['label'] }}</a>
            @endforeach
        </nav>
        <div class="mt-3 flex gap-3 border-t border-white/10 pt-4">
            <a href="{{ route('login') }}" class="btn btn-ghost flex-1 !py-2.5 text-[13px]">Ingresar</a>
            <a href="{{ route('catalogo.index') }}" class="btn btn-coral flex-1 !py-2.5 text-[13px]">Ver catálogo</a>
        </div>
    </div>
</header>