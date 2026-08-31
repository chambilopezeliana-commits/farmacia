<x-layouts.marketing>
    <x-slot name="title">Precios | {{ config('site.brand') }}</x-slot>

    <section class="relative overflow-hidden pt-16">
        <div class="pointer-events-none absolute inset-0">
            <div class="absolute -top-24 left-1/3 h-[400px] w-[400px] rounded-full bg-[#d8e86e]/40 blur-3xl"></div>
        </div>
        <div class="relative mx-auto max-w-7xl px-4 py-16 text-center sm:px-6 lg:px-8">
            <p class="eyebrow justify-center">Precios transparentes</p>
            <h1 class="mx-auto mt-5 max-w-3xl font-display text-[42px] font-bold leading-[1.05] sm:text-[54px]">{{ config('site.currency') }} 3,500 al año por todo lo que tu farmacia necesita</h1>
            <p class="mx-auto mt-4 text-[14px] text-[#58727d]">≈ US$503 al año · tipo de cambio Bs 6,96 por US$</p>
            <p class="mx-auto mt-4 max-w-lg text-[16px] text-[#58727d]">Acceso completo al software de facturación e inventario más versátil. Sin cargos ocultos.</p>
        </div>
    </section>

    @php $plans = config('site.pricing'); $default = $plans['plans'][0]; @endphp
    <section class="mx-auto max-w-5xl px-4 pb-20 sm:px-6 lg:px-8">
        <div x-data="{ i: 0 }">
            <div class="flex flex-wrap justify-center gap-3">
                @foreach ($plans['plans'] as $i => $plan)
                    <button @click="i = {{ $i }}" :class="i === {{ $i }} ? 'bg-gradient-to-r from-[#d9f99d] to-[#34d399] text-[#04121d] shadow-lg' : 'border border-white/15 bg-white/5 text-white hover:border-[#22d3ee]'" class="rounded-full px-6 py-3 text-[14px] font-bold transition-colors">
                        {{ $plan['label'] }}
                        @if (!empty($plan['tag'])) <span class="ml-2 rounded-full bg-[#d8e86e] px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide text-[#04121d]">{{ $plan['tag'] }}</span> @endif
                    </button>
                @endforeach
            </div>

            @foreach ($plans['plans'] as $i => $plan)
                <div x-show="i === {{ $i }}" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" class="mt-12">
                    <div class="relative overflow-hidden rounded-3xl bg-[#123b55] p-8 text-white shadow-2xl sm:p-12">
                        <div class="pointer-events-none absolute -right-20 -top-24 h-72 w-72 rounded-full bg-[#d8e86e]/20 blur-3xl"></div>
                        <div class="relative grid gap-10 lg:grid-cols-2">
                            <div>
                                <p class="eyebrow text-[#d8e86e]">{{ strtoupper('Acceso premium') }}</p>
                                <h2 class="mt-4 font-display text-[34px] font-bold">{{ $plan['label'] }}</h2>
                                <p class="mt-2 text-[14px] text-[#c2d2d5]">{{ $plan['billed_for'] ?? $plan['label'] }}. Óptimo para tu negocio en crecimiento.</p>
                                <div class="mt-7 flex items-end gap-3">
                                    <span class="font-display text-[54px] font-bold leading-none">
                                        {{ config('site.currency') }} {{ $loop->first ? $plan['annual_price'] : $plan['total'] }}
                                    </span>
                                    @if (!empty($plan['save']))
                                        <span class="rounded-full bg-[#f2835d] px-3 py-1 text-[12px] font-bold">¡Ahorra {{ config('site.currency') }} {{ number_format($plan['save']) }}!</span>
                                    @endif
                                </div>
                                <p class="mt-3 text-[12px] text-[#9fc4bd]">
                                    @if ($loop->first)
                                        {{ config('site.currency') }} {{ number_format($plan['annual_price']) }}/año · Todos los precios en un solo cargo anual
                                    @else
                                        Facturado por {{ strtolower($plan['label']) }} · {{ config('site.currency') }} {{ number_format($plan['annual_price']) }}/año
                                    @endif
                                </p>
                                <a href="{{ route('catalogo.index') }}" class="btn btn-coral mt-8">Activar ahora</a>
                            </div>
                            <div class="rounded-2xl bg-white/10 p-7 ring-1 ring-white/20 backdrop-blur">
                                <h3 class="text-[11px] font-bold uppercase tracking-[.14em] text-[#d8e86e]">Características principales</h3>
                                <ul class="mt-5 space-y-3.5 text-[14px] font-semibold">
                                    @foreach (array_slice($plans['included'], 0, 8) as $item)
                                        <li class="flex items-center gap-3"><span class="grid h-5 w-5 place-items-center rounded-full bg-[#d8e86e]"><svg viewBox="0 0 24 24" fill="none" stroke="#123b55" stroke-width="3" stroke-linecap="round" class="h-3 w-3"><path d="m5 13 4 4L19 7"/></svg></span>{{ $item }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-20">
            <h2 class="text-center font-display text-[34px] font-bold">¿Por qué elegir {{ config('site.brand') }}?</h2>
            <div class="mt-10 overflow-x-auto rounded-2xl border border-[#123b55]/10">
                <table class="w-full min-w-[640px] text-[13px]">
                    <thead>
                        <tr class="bg-[#b9dfdf]/25 text-left">
                            @foreach ($plans['comparison']['columns'] as $col)
                                <th class="px-5 py-4 font-bold {{ $loop->first ? '' : 'text-center' }}">{{ $col }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($plans['comparison']['rows'] as $row)
                            <tr class="border-t border-[#123b55]/10">
                                <td class="px-5 py-4 font-semibold">{{ $row[0] }}</td>
                                @foreach (array_slice($row, 1) as $j => $cell)
                                    <td class="px-5 py-4 text-center">
                                        @if (in_array($cell, ['✓', '✗'], true))
                                            <span class="mx-auto grid h-6 w-6 place-items-center rounded-full {{ $cell === '✓' ? 'bg-[#d8eee4] text-emerald-700' : 'bg-rose-100 text-rose-500' }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" class="h-3.5 w-3.5"><path d="{{ $cell === '✓' ? 'm5 13 4 4L19 7' : 'M6 6l12 12M18 6 6 18' }}"/></svg></span>
                                        @else
                                            <span class="{{ str_contains($cell, config('site.currency').' 3,500') ? 'font-bold text-[#22d3ee]' : '' }}">{{ $cell }}</span>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-20 grid gap-8 lg:grid-cols-2">
            <div class="card-soft rounded-2xl p-8">
                <h3 class="font-display text-[24px] font-bold">Costos típicos del software</h3>
                <ul class="mt-6 divide-y divide-[#123b55]/10">
                    @foreach ($plans['savings']['traditional'] as $row)
                        <li class="flex items-center justify-between py-3 text-[14px]"><span class="text-[#58727d]">{{ $row[0] }}</span><span class="font-bold">{{ $row[1] }}</span></li>
                    @endforeach
                </ul>
            </div>
            <div class="reveal rounded-2xl bg-[#123b55] p-8 text-white">
                <h3 class="font-display text-[24px] font-bold">Ahorro con {{ config('site.brand') }}</h3>
                <ul class="mt-6 divide-y divide-white/10">
                    @foreach ($plans['savings']['common'] as $row)
                        <li class="flex items-center justify-between py-3 text-[14px]"><span class="text-[#9fc4bd]">{{ $row[0] }}</span><span class="font-bold">{{ $row[1] }}</span></li>
                    @endforeach
                </ul>
                <p class="mt-6 rounded-xl bg-[#d8e86e] px-4 py-3 text-center font-display text-[30px] font-bold text-[#04121d]">{{ config('site.currency') }} 5,000+ <span class="text-[14px]">ahorro anual</span></p>
            </div>
        </div>
    </section>

    <section class="border-t border-[#123b55]/10 bg-[#fbfaf6]">
        <div class="mx-auto max-w-3xl px-4 py-20 sm:px-6 lg:px-8">
            <p class="eyebrow justify-center">Preguntas frecuentes</p>
            <h2 class="mt-4 text-center font-display text-[36px] font-bold leading-tight sm:text-[44px]">Todo lo que necesitas saber</h2>
            <div class="mt-12 space-y-4">
                @foreach (array_slice(config('site.faqs'), 0, 5) as $faq)
                    <div class="card-soft overflow-hidden rounded-2xl" x-data="{ open: false }">
                        <button @click="open = !open" class="flex w-full items-center justify-between gap-4 px-6 py-5 text-left">
                            <span class="font-bold">{{ $faq['pregunta'] }}</span>
                            <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-[#d8eee4] text-[#04121d] transition-transform" :class="open ? 'rotate-180' : ''"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" class="h-4 w-4"><path d="m6 9 6 6 6-6"/></svg></span>
                        </button>
                        <div x-show="open" x-cloak class="accordion-enter px-6 pb-5 text-[14px] leading-relaxed text-[#58727d]">{{ $faq['respuesta'] }}</div>
                    </div>
                @endforeach
            </div>
            <p class="mt-8 text-center text-[14px] text-[#58727d]">¿Más dudas? <a href="{{ route('web.faqs') }}" class="font-bold text-[#f2835d] underline-offset-4 hover:underline">Revisa el FAQ completo</a>.</p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
        <div class="reveal relative overflow-hidden rounded-3xl bg-[#f2835d] px-8 py-14 text-center text-white">
            <h2 class="mx-auto max-w-2xl font-display text-[38px] font-bold leading-tight sm:text-[46px]">Empieza con solo {{ config('site.currency') }} 3,500 al año</h2>
            <p class="mx-auto mt-4 max-w-lg text-[15px] text-white/90">Sin sorpresas. Sin software anticuado. Sin intermediarios.</p>
            <a href="{{ route('catalogo.index') }}" class="btn btn-white mt-8">Explorar Farmacia Vital ahora</a>
        </div>
    </section>
</x-layouts.marketing>