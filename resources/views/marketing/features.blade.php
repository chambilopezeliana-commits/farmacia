<x-layouts.marketing>
    <x-slot name="title">Funciones | {{ config('site.brand') }}</x-slot>

    <section class="relative overflow-hidden pt-16">
        <div class="pointer-events-none absolute inset-0">
            <div class="absolute -top-24 right-[-6%] h-[400px] w-[400px] rounded-full bg-[#b9dfdf]/50 blur-3xl"></div>
            <div class="absolute bottom-0 left-[-10%] h-[340px] w-[340px] rounded-full bg-[#f2835d]/25 blur-3xl"></div>
        </div>
        <div class="relative mx-auto flex max-w-7xl flex-wrap items-center gap-10 px-4 py-16 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <p class="eyebrow">Funciones</p>
                <h1 class="mt-5 font-display text-[42px] font-bold leading-[1.05] text-white sm:text-[54px]">Todo lo que tu farmacia necesita, en un solo sistema</h1>
                <p class="mt-6 max-w-lg text-[16px] leading-relaxed text-slate-300">Desde la facturación hasta los reportes: descubre cómo cada función simplifica tu día a día.</p>
                <a href="{{ route('catalogo.index') }}" class="btn btn-coral mt-8">Explorar el catálogo</a>
            </div>
            <div class="ml-auto hidden lg:block">
                <div class="relative">
                    <div class="grid h-64 w-80 place-items-center rounded-[46%_54%_42%_58%/44%_42%_58%_56%] bg-[#d8e86e]/70">
                        @include('marketing.partials.icon', ['icon' => 'chart', 'class' => 'h-24 w-24 text-[#d9f99d]'])
                    </div>
                    <div class="glass absolute -bottom-4 -left-6 rounded-xl px-4 py-3 text-[12px] font-bold shadow-xl">19+ funciones incluidas</div>
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <p class="eyebrow justify-center">Todo lo que necesitas</p>
        <h2 class="mx-auto mt-4 max-w-xl text-center font-display text-[36px] font-bold leading-tight text-white sm:text-[44px]">Una solución integral con todas las herramientas</h2>
        <div class="mt-14 grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @foreach (config('site.features') as $feature)
                <div class="card-soft reveal group rounded-2xl p-6 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl">
                    <span class="grid h-11 w-11 place-items-center rounded-xl bg-[#d8eee4] text-[#04121d] transition-colors group-hover:bg-[#d8e86e]">
                        @include('marketing.partials.icon', ['icon' => $feature['icon'], 'class' => 'h-5 w-5'])
                    </span>
                    <h3 class="mt-4 font-bold text-white">{{ $feature['title'] }}</h3>
                    <p class="mt-2 text-[13px] leading-relaxed text-slate-300">{{ $feature['description'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section class="border-y border-white/10 bg-white/[0.04]">
        <div class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <p class="eyebrow justify-center">Funciones principales</p>
                <h2 class="mt-4 font-display text-[38px] font-bold leading-tight sm:text-[46px] text-white">Impresiona a tus clientes, sorpréndete tú</h2>
            </div>
            <div class="mx-auto mt-14 max-w-5xl" x-data="{ tab: 0 }">
                <div class="flex flex-wrap justify-center gap-3">
                    @foreach (array_keys(config('site.core_features')) as $i => $label)
                        <button @click="tab = {{ $i }}" :class="tab === {{ $i }} ? 'bg-gradient-to-r from-[#d9f99d] to-[#34d399] text-[#04121d] shadow-lg' : 'border border-white/25 bg-white/10 text-white hover:border-[#22d3ee] hover:bg-white/15'" class="rounded-full px-5 py-2.5 text-[13px] font-bold uppercase tracking-wide transition-colors">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>
                <div class="mt-10 rounded-2xl border border-white/15 bg-white/[0.07] p-8 backdrop-blur sm:p-10">
                    @foreach (config('site.core_features') as $i => $items)
                        <div x-show="tab === {{ $i }}" x-cloak>
                            @php $half = (int) ceil(count($items) / 2); $columns = array_chunk($items, $half); @endphp
                            <div class="grid gap-8 md:grid-cols-2">
                                @foreach ($columns as $column)
                                    <ul class="space-y-5">
                                        @foreach ($column as $item)
                                            <li class="flex gap-4">
                                                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-[#d8eee4] text-[#04121d]"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4"><path d="m5 13 4 4L19 7"/></svg></span>
                                                <div><p class="font-bold text-white">{{ $item['title'] }}</p><p class="text-[13px] leading-relaxed text-slate-300">{{ $item['description'] }}</p></div>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
        <div class="reveal overflow-hidden rounded-3xl bg-[#123b55] px-8 py-12 text-white sm:px-14">
            <div class="grid items-center gap-8 lg:grid-cols-2">
                <div>
                    <h2 class="font-display text-[34px] font-bold leading-tight">Sin extras. Sin cargos ocultos. Un plan con todo incluido.</h2>
                </div>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('web.pricing') }}" class="btn btn-coral">Ver precios</a>
                    <a href="{{ route('catalogo.index') }}" class="btn btn-white">Ver catálogo</a>
                </div>
            </div>
        </div>
    </section>
</x-layouts.marketing>