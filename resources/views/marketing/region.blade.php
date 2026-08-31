<x-layouts.marketing>
    <x-slot name="title">Software para farmacias en {{ $region['name'] }} | {{ config('site.brand') }}</x-slot>

    <section class="relative overflow-hidden pt-16">
        <div class="pointer-events-none absolute inset-0">
            <div class="absolute -top-24 right-[-8%] h-[380px] w-[380px] rounded-full bg-[#b9dfdf]/50 blur-3xl"></div>
            <div class="absolute bottom-0 left-[-8%] h-[340px] w-[340px] rounded-full bg-[#d8e86e]/40 blur-3xl"></div>
        </div>
        <div class="relative mx-auto max-w-3xl px-4 py-16 text-center sm:px-6 lg:px-8">
            <p class="eyebrow justify-center">Software para farmacias</p>
            <h1 class="mt-5 font-display text-[40px] font-bold leading-[1.08] sm:text-[50px]">Software de facturación e inventario para farmacias en {{ $region['name'] }}</h1>
            <p class="mx-auto mt-6 max-w-lg text-[16px] leading-relaxed text-[#58727d]">
                {{ config('site.brand') }} ayuda a las farmacias de {{ $region['name'] }} a facturar más rápido, cuidar su inventario y reducir pérdidas por vencimientos. Todo en la nube, con un precio justo y soporte real.
            </p>
            <a href="{{ route('catalogo.index') }}" class="btn btn-coral mt-8">Ver catálogo en {{ $region['name'] }}</a>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 pb-20 sm:px-6 lg:px-8">
        <div class="grid gap-6 md:grid-cols-3">
            @foreach (config('site.home_features') as $i => $feature)
                @if ($i < 3)
                    <div class="card-soft rounded-2xl p-7">
                        <span class="grid h-11 w-11 place-items-center rounded-xl bg-[#d8eee4] text-[#04121d]">@include('marketing.partials.icon', ['icon' => $i === 0 ? 'receipt' : ($i === 1 ? 'layers' : 'cart'), 'class' => 'h-5 w-5'])</span>
                        <h3 class="mt-4 font-bold">{{ $feature['title'] }}</h3>
                        <p class="mt-2 text-[13px] leading-relaxed text-[#58727d]">{{ $feature['description'] }}</p>
                    </div>
                @endif
            @endforeach
        </div>

        <div class="reveal mt-20 grid items-center gap-10 lg:grid-cols-2">
            <div>
                <p class="eyebrow">¿Por qué {{ $region['name'] }}?</p>
                <h2 class="mt-4 font-display text-[34px] font-bold leading-tight">Una herramienta pensada para farmacias reales</h2>
                <p class="mt-5 leading-relaxed text-[#58727d]">Cada farmacia es distinta, pero todas comparten el mismo reto: atender rápido, no quedarse sin existencias y no perder dinero en vencimientos. {{ config('site.brand') }} resuelve eso con funciones simples y un solo plan.</p>
                <ul class="mt-6 space-y-3">
                    @foreach (['Punto de venta ágil con clientes', 'Inventario por lotes y alertas de vencimiento', 'Entradas y salidas con política FEFO', 'Medicamentos con stock mínimo y categorías', 'Usuarios con roles de administrador y vendedor'] as $item)
                        <li class="flex items-center gap-3 text-[14px] font-semibold"><span class="grid h-6 w-6 shrink-0 place-items-center rounded-full bg-[#d8e86e]"><svg viewBox="0 0 24 24" fill="none" stroke="#123b55" stroke-width="3" stroke-linecap="round" class="h-3 w-3"><path d="m5 13 4 4L19 7"/></svg></span>{{ $item }}</li>
                    @endforeach
                </ul>
                <a href="{{ route('web.pricing') }}" class="btn btn-ink mt-8">Ver precios</a>
            </div>
            <div class="rounded-3xl bg-[#123b55] p-10 text-white">
                <h3 class="font-display text-[26px] font-bold">Otras ciudades donde operamos</h3>
                <div class="mt-6 grid grid-cols-2 gap-3">
                    @foreach (config('site.regions') as $other)
                        @if ($other['slug'] !== $region['slug'])
                            <a href="{{ route('web.region', $other['slug']) }}" class="rounded-xl bg-white/10 px-4 py-3 text-[14px] font-semibold ring-1 ring-white/20 transition-colors hover:bg-white/20">{{ $other['name'] }}</a>
                        @else
                            <span class="rounded-xl bg-[#d8e86e] px-4 py-3 text-[14px] font-bold text-[#04121d]">{{ $other['name'] }}</span>
                        @endif
                    @endforeach
                </div>
                <p class="mt-6 rounded-xl bg-[#f2835d] px-4 py-3 text-center text-[13px] font-bold">Un solo sistema. Todo lo que tu farmacia necesita.</p>
            </div>
        </div>
    </section>
</x-layouts.marketing>