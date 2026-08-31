<x-layouts.marketing>
    <x-slot name="title">{{ config('site.brand') }} | {{ config('site.tagline') }}</x-slot>

    {{-- ===================== HERO ===================== --}}
    <section class="relative overflow-hidden pt-24">
        <div class="pointer-events-none absolute inset-0">
            <div class="absolute -top-32 right-[-10%] h-[480px] w-[480px] rounded-full bg-[#22d3ee]/10 blur-3xl"></div>
            <div class="absolute bottom-0 left-[-8%] h-[380px] w-[380px] rounded-full bg-[#34d399]/10 blur-3xl"></div>
        </div>
        <div class="relative mx-auto grid max-w-7xl items-center gap-14 px-4 pb-20 pt-10 sm:px-6 lg:grid-cols-[1.05fr_.95fr] lg:px-8">
            <div>
                <p class="eyebrow">Ventas, inventario y clientes para farmacias</p>
                <h1 class="mt-5 font-display text-[44px] font-bold leading-[1.02] sm:text-[58px] lg:text-[66px] text-white">
                    Tu farmacia, <em class="not-italic bg-gradient-to-r from-[#d9f99d] via-[#34d399] to-[#22d3ee] bg-clip-text text-transparent">inventario y ventas al día.</em>
                </h1>
                <p class="mt-6 max-w-lg text-[17px] leading-relaxed text-[#93a8b7]">
                    Un sistema de gestión de farmacia: punto de venta ágil, inventario por lotes con política FEFO, medicamentos con vencimientos, clientes con historial y usuarios con roles.
                </p>
                <div class="mt-9 flex flex-wrap items-center gap-4">
                    <a href="{{ route('catalogo.index') }}" class="btn btn-coral">Ver catálogo <span aria-hidden="true">&rarr;</span></a>
                    <a href="#demo" class="btn btn-ghost">Ver cómo funciona</a>
                </div>
                <div class="mt-10 flex flex-wrap items-center gap-x-6 gap-y-3">
                    @foreach (['Ventas', 'Inventario FEFO', 'Clientes', 'Roles de acceso'] as $chip)
                        <span class="inline-flex items-center gap-2 text-[13px] font-semibold text-[#b9cdd9]">
                            <span class="grid h-5 w-5 place-items-center rounded-full bg-[#d9f99d]"><svg viewBox="0 0 24 24" fill="none" stroke="#04121d" stroke-width="3" stroke-linecap="round" class="h-3 w-3"><path d="m5 13 4 4L19 7"/></svg></span>
                            {{ $chip }}
                        </span>
                    @endforeach
                </div>
            </div>

            {{-- Panel de control (mockup) --}}
            <div id="demo" class="relative">
                <div class="absolute -bottom-6 -right-4 top-10 hidden rounded-[46%_54%_42%_58%/44%_42%_58%_56%] bg-[#22d3ee]/10 sm:block"></div>
                <div class="relative overflow-hidden rounded-2xl border border-white/10 bg-white/5 shadow-[0_30px_60px_rgba(0,0,0,.45)] backdrop-blur">
                    <div class="flex items-center gap-2 border-b border-white/10 bg-black/20 px-4 py-3">
                        <span class="h-3 w-3 rounded-full bg-[#fb7185]"></span><span class="h-3 w-3 rounded-full bg-[#fbbf24]"></span><span class="h-3 w-3 rounded-full bg-[#34d399]"></span>
                        <span class="ml-3 flex-1 rounded-full bg-white/10 px-3 py-1 text-[11px] text-[#93a8b7]">app.farmacia-vital.com/panel</span>
                    </div>
                    <div class="flex">
                        <div class="hidden w-44 border-r border-white/10 bg-black/20 p-4 sm:block">
                            <div class="mb-5 flex items-center gap-2"><span class="grid h-7 w-7 place-items-center rounded-[9px] rounded-bl-[3px] bg-[#d9f99d] text-[#04121d]"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" class="h-4 w-4"><path d="M12 5v14M5 12h14"/></svg></span><span class="text-[12px] font-bold text-white">Farmacia Vital</span></div>
                            @foreach (['Panel', 'Ventas', 'Inventario', 'Clientes', 'Categorías'] as $i => $m)
                                <div class="{{ $i === 0 ? 'bg-[#d9f99d] text-[#04121d]' : 'text-[#93a8b7]' }} mb-1.5 rounded-lg px-3 py-2 text-[12px] font-semibold">{{ $m }}</div>
                            @endforeach
                        </div>
                        <div class="flex-1 p-5">
                            <div class="mb-4 flex items-center justify-between">
                                <div><p class="text-[11px] font-bold uppercase tracking-wider text-[#22d3ee]">Resumen del día</p><h3 class="font-display text-lg font-bold text-white">¡Buen día!</h3></div>
                                <span class="rounded-full bg-[#34d399]/15 px-3 py-1 text-[11px] font-bold text-[#6ee7b7]">● En operación</span>
                            </div>
                            <div class="grid grid-cols-3 gap-3">
                                @foreach ([['Ventas hoy', '12'], ['Stock bajo', '7'], ['Vencen pronto', '3']] as $m)
                                    <div class="rounded-xl border border-white/10 bg-white/5 p-3">
                                        <p class="text-[10px] font-semibold text-[#93a8b7]">{{ $m[0] }}</p>
                                        <p class="mt-1 font-display text-[20px] font-bold text-white">{{ $m[1] }}</p>
                                    </div>
                                @endforeach
                            </div>
                            <div class="mt-4 overflow-hidden rounded-xl border border-white/10">
                                <div class="flex items-center justify-between bg-white/5 px-4 py-2 text-[10px] font-bold uppercase tracking-wider text-[#93a8b7]"><span>Medicamento</span><span>Estado</span></div>
                                @foreach ([['Paracetamol 500 mg', 'En stock', 'text-[#6ee7b7]'], ['Amoxicilina 500 mg', 'Bajo', 'text-[#fcd34d]'], ['Vitamina C 1 g', 'En stock', 'text-[#6ee7b7]']] as $r)
                                    <div class="flex items-center justify-between border-t border-white/10 px-4 py-2.5 text-[12px]"><span class="font-semibold text-white">{{ $r[0] }}</span><span class="{{ $r[2] }}">{{ $r[1] }}</span></div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                <div class="glass absolute -right-2 -top-4 flex items-center gap-2.5 rounded-xl px-4 py-3 text-[12px] font-bold text-white shadow-xl sm:-right-8">
                    <span class="grid h-8 w-8 place-items-center rounded-lg bg-[#d9f99d]"><svg viewBox="0 0 24 24" fill="none" stroke="#04121d" stroke-width="2.5" stroke-linecap="round" class="h-4 w-4"><path d="m5 13 4 4L19 7"/></svg></span>
                    Inventario por lotes (FEFO)
                </div>
            </div>
        </div>
    </section>

    {{-- ===================== STATS ===================== --}}
    <section class="border-y border-white/10 bg-black/20">
        <div class="mx-auto grid max-w-7xl grid-cols-2 gap-8 px-4 py-14 sm:px-6 md:grid-cols-4 lg:px-8">
            @foreach (config('site.stats') as $stat)
                <div class="text-center">
                    <p class="font-display text-[42px] font-bold leading-none text-white">
                        <span data-counter="{{ $stat['value'] }}" data-suffix="{{ $stat['suffix'] }}">0{{ $stat['suffix'] }}</span>
                    </p>
                    <p class="mt-2 text-[12px] font-semibold uppercase tracking-[.12em] text-[#22d3ee]">{{ $stat['label'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ===================== EL SISTEMA ===================== --}}
    <section class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
        <div class="grid items-center gap-14 lg:grid-cols-2">
            <div class="reveal">
                <p class="eyebrow">De acuerdo a tu sistema</p>
                <h2 class="mt-4 font-display text-[38px] font-bold leading-tight text-white sm:text-[46px]">
                    ¿Qué <em class="not-italic bg-gradient-to-r from-[#d9f99d] to-[#22d3ee] bg-clip-text text-transparent">es</em> Farmacia Vital?
                </h2>
                <p class="mt-6 leading-relaxed text-[#93a8b7]">
                    Un sistema de gestión completo para farmacias: punto de venta, inventario por lotes con política FEFO, catálogo de medicamentos, clientes con historial y usuarios con roles.
                </p>
                <p class="mt-4 leading-relaxed text-[#93a8b7]">
                    Registra ventas y el stock se descuenta solo. Da de alta entradas y salidas por lote, vigila vencimientos y stock mínimo, anula ventas con un clic y define quién puede ver cada módulo. Simple de aprender y a un costo justo.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <span class="rounded-full bg-[#34d399]/15 px-4 py-2 text-[12px] font-bold text-[#6ee7b7]">Inventario por lotes</span>
                    <span class="rounded-full bg-[#22d3ee]/15 px-4 py-2 text-[12px] font-bold text-[#67e8f9]">Política FEFO</span>
                    <span class="rounded-full bg-[#d9f99d]/15 px-4 py-2 text-[12px] font-bold text-[#d9f99d]">Usuarios con roles</span>
                </div>
            </div>
            <div class="reveal">
                <div class="relative rounded-[46%_54%_42%_58%/44%_42%_58%_56%] bg-white/5 p-2">
                    <div class="overflow-hidden rounded-[46%_54%_42%_58%/44%_42%_58%_56%]">
                        <img src="https://images.unsplash.com/photo-1585435557343-3b092031a831?auto=format&fit=crop&w=1000&q=85" alt="Productos de farmacia organizados" class="h-[420px] w-full object-cover">
                    </div>
                    <div class="glass absolute -left-4 bottom-10 rounded-xl px-5 py-4 shadow-xl">
                        <p class="text-3xl font-bold text-white">FEFO</p>
                        <p class="mt-1 text-[12px] font-semibold text-[#67e8f9]">Primero expira, primero sale</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===================== SHOWCASE ===================== --}}
    <section class="border-y border-white/10 bg-black/20">
        <div class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <p class="eyebrow justify-center">Muestra de producto</p>
                <h2 class="mt-4 font-display text-[38px] font-bold leading-tight text-white sm:text-[46px]">Vive el futuro de la gestión farmacéutica</h2>
                <p class="mt-4 text-[#93a8b7]">Una solución moderna que se adapta a lo que tu farmacia necesita.</p>
            </div>

            <div class="mx-auto mt-14 max-w-5xl" x-data="{ tab: 0 }">
                <div class="flex flex-wrap justify-center gap-3">
                    @foreach (config('site.showcase') as $i => $item)
                        <button @click="tab = {{ $i }}" :class="tab === {{ $i }} ? 'bg-gradient-to-r from-[#d9f99d] to-[#34d399] text-[#04121d] shadow-lg' : 'border border-white/15 bg-white/5 text-white hover:border-[#22d3ee]'" class="rounded-full px-5 py-2.5 text-[13px] font-bold transition-colors">
                            {{ $item['title'] }}
                        </button>
                    @endforeach
                </div>
                <div class="mt-10">
                    @foreach (config('site.showcase') as $i => $item)
                        @php $icon = match ($i) { 0 => 'chart', 1 => 'cart', 2 => 'layers', 3 => 'scan', default => 'book' }; @endphp
                        <div x-show="tab === {{ $i }}" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                            <div class="card-soft grid gap-8 rounded-2xl p-8 lg:grid-cols-2 lg:p-12">
                                <div>
                                    <p class="eyebrow">Funcionalidad real</p>
                                    <h3 class="mt-4 font-display text-[30px] font-bold text-white">{{ $item['title'] }}</h3>
                                    <p class="mt-4 leading-relaxed text-[#93a8b7]">{{ $item['description'] }}</p>
                                    <ul class="mt-6 space-y-3">
                                        @foreach ($item['points'] as $point)
                                            <li class="flex items-center gap-3 text-[14px] font-semibold text-white">
                                                <span class="grid h-6 w-6 shrink-0 place-items-center rounded-full bg-[#d9f99d]"><svg viewBox="0 0 24 24" fill="none" stroke="#04121d" stroke-width="3" stroke-linecap="round" class="h-3 w-3"><path d="m5 13 4 4L19 7"/></svg></span>
                                                {{ $point }}
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                                <div class="grid place-items-center rounded-2xl bg-gradient-to-br from-[#0d2b42] to-[#062b3d] ring-1 ring-white/10">
                                    @include('marketing.partials.icon', ['icon' => $icon, 'class' => 'h-28 w-28 text-[#d9f99d]'])
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- ===================== FEATURES GRID ===================== --}}
    <section class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <p class="eyebrow justify-center">Funciones del sistema</p>
            <h2 class="mt-4 font-display text-[38px] font-bold leading-tight text-white sm:text-[46px]">Todo lo que tu farmacia necesita. Sin relleno.</h2>
            <p class="mt-4 text-[#93a8b7]">Un conjunto de herramientas reales para la operación diaria de tu farmacia.</p>
        </div>
        <div class="mt-14 grid gap-6 md:grid-cols-2">
            @foreach (config('site.home_features') as $feature)
                <article class="card-soft reveal group overflow-hidden rounded-2xl transition-all duration-300 hover:-translate-y-1 hover:shadow-xl">
                    <div class="relative h-52 overflow-hidden">
                        <img src="{{ $feature['image'] }}" alt="{{ $feature['title'] }}" loading="lazy" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#04121d]/90 to-transparent"></div>
                        <div class="absolute bottom-4 left-4 flex gap-2">
                            @foreach ($feature['badge'] as $badge)
                                <span class="rounded-full bg-[#d9f99d]/90 px-3 py-1 text-[11px] font-bold text-[#04121d]">{{ $badge }}</span>
                            @endforeach
                        </div>
                    </div>
                    <div class="p-7">
                        <h3 class="font-display text-[22px] font-bold text-white">{{ $feature['title'] }}</h3>
                        <p class="mt-3 text-[14px] leading-relaxed text-[#93a8b7]">{{ $feature['description'] }}</p>
                    </div>
                </article>
            @endforeach
        </div>
        <div class="mt-12 text-center">
            <a href="{{ route('web.features') }}" class="btn btn-ink">Explorar todas las funciones <span aria-hidden="true">&rarr;</span></a>
        </div>
    </section>

    {{-- ===================== CTA ACCESO ===================== --}}
    <section class="mx-auto max-w-7xl px-4 pb-20 sm:px-6 lg:px-8">
        <div class="reveal relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#0d2b42] to-[#062b3d] px-8 py-12 text-white ring-1 ring-white/10 sm:px-14">
            <div class="pointer-events-none absolute -right-16 -top-20 h-72 w-72 rounded-full bg-[#22d3ee]/15 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-24 -left-10 h-64 w-64 rounded-full bg-[#34d399]/15 blur-3xl"></div>
            <div class="relative grid items-center gap-10 lg:grid-cols-[1.4fr_1fr]">
                <div>
                    <p class="eyebrow text-[#d9f99d]">Todo en un solo panel</p>
                    <h2 class="mt-4 font-display text-[38px] font-bold leading-tight">Tu farmacia lista hoy, no mañana.</h2>
                    <p class="mt-4 max-w-md text-[15px] text-[#b9cdd9]">Ventas, inventario por lotes, medicamentos, clientes y roles de acceso. Ingresa al catálogo y configura tu panel en minutos.</p>
                </div>
                <div class="flex flex-col gap-4">
                    <a href="{{ route('catalogo.index') }}" class="btn btn-coral">Ver catálogo <span aria-hidden="true">&rarr;</span></a>
                    <a href="{{ route('login') }}" class="btn btn-ghost">Ya tengo cuenta · Ingresar</a>
                </div>
            </div>
        </div>
    </section>

    {{-- ===================== TESTIMONIOS ===================== --}}
    <section class="border-y border-white/10 bg-black/20">
        <div class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <p class="eyebrow justify-center">Testimonios</p>
                <h2 class="mt-4 font-display text-[38px] font-bold leading-tight text-white sm:text-[46px]">Lo que dicen nuestros clientes</h2>
            </div>
            <div class="mx-auto mt-14 max-w-3xl" x-data="{ i: 0 }">
                <div class="relative overflow-hidden">
                    @foreach (config('site.testimonials') as $index => $t)
                        <figure x-show="i === {{ $index }}" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-6" x-transition:enter-end="opacity-100 translate-x-0" class="card-soft rounded-2xl p-10 text-center">
                            <span class="mx-auto grid h-11 w-11 place-items-center rounded-full bg-[#d9f99d] font-display text-2xl font-bold text-[#04121d]">"</span>
                            <blockquote class="mx-auto mt-6 max-w-xl text-[19px] leading-relaxed font-display text-white">"{{ $t['quote'] }}"</blockquote>
                            <figcaption class="mt-6">
                                <p class="font-bold text-white">{{ $t['name'] }} <span class="font-normal text-[#93a8b7]">• {{ $t['place'] }}</span></p>
                                <span class="mt-1 inline-block rounded-full bg-[#34d399]/15 px-3 py-1 text-[11px] font-bold text-[#6ee7b7]">{{ $t['feature'] }}</span>
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
                <div class="mt-8 flex items-center justify-center gap-4">
                    <button @click="i = (i - 1 + {{ count(config('site.testimonials')) }}) % {{ count(config('site.testimonials')) }}" class="grid h-10 w-10 place-items-center rounded-full border border-white/15 text-white transition-colors hover:border-[#22d3ee] hover:text-[#22d3ee]" aria-label="Anterior">&#8592;</button>
                    <div class="flex gap-2">
                        @foreach (config('site.testimonials') as $index => $t)
                            <button @click="i = {{ $index }}" :class="i === {{ $index }} ? 'bg-[#22d3ee]' : 'bg-white/15'" class="h-2 w-2 rounded-full transition-colors" :aria-label="'Ir al testimonio {{ $index + 1 }}'"></button>
                        @endforeach
                    </div>
                    <button @click="i = (i + 1) % {{ count(config('site.testimonials')) }}" class="grid h-10 w-10 place-items-center rounded-full border border-white/15 text-white transition-colors hover:border-[#22d3ee] hover:text-[#22d3ee]" aria-label="Siguiente">&#8594;</button>
                </div>
            </div>
        </div>
    </section>

    {{-- ===================== FAQ ===================== --}}
    <section class="mx-auto max-w-3xl px-4 py-20 sm:px-6 lg:px-8">
        <div class="text-center">
            <p class="eyebrow justify-center">Preguntas frecuentes</p>
            <h2 class="mt-4 font-display text-[38px] font-bold leading-tight text-white sm:text-[46px]">Resolvemos tus dudas</h2>
        </div>
        <div class="mt-12 space-y-4">
            @foreach (array_slice(config('site.faqs'), 0, 5) as $index => $faq)
                <div class="card-soft overflow-hidden rounded-2xl" x-data="{ open: false }">
                    <button @click="open = !open" class="flex w-full items-center justify-between gap-4 px-6 py-5 text-left">
                        <span class="font-bold text-white">{{ $faq['pregunta'] }}</span>
                        <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-white/10 text-[#d9f99d] transition-transform" :class="open ? 'rotate-180' : ''">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" class="h-4 w-4"><path d="m6 9 6 6 6-6"/></svg>
                        </span>
                    </button>
                    <div x-show="open" x-cloak class="accordion-enter px-6 pb-5 text-[14px] leading-relaxed text-[#93a8b7]">{{ $faq['respuesta'] }}</div>
                </div>
            @endforeach
        </div>
        <p class="mt-8 text-center text-[14px] text-[#93a8b7]">¿No encontraste tu respuesta? <a href="{{ route('web.faqs') }}" class="font-bold text-[#22d3ee] underline-offset-4 hover:underline">Mira las preguntas frecuentes</a> o <a href="{{ route('web.contact') }}" class="font-bold text-[#d9f99d] underline-offset-4 hover:underline">contáctanos</a>.</p>
    </section>

    {{-- ===================== BLOG ===================== --}}
    <section class="border-t border-white/10 bg-black/20">
        <div class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-end justify-between gap-6">
                <div>
                    <p class="eyebrow">Artículos relacionados</p>
                    <h2 class="mt-4 font-display text-[38px] font-bold leading-tight text-white">Quizás también te interesan</h2>
                </div>
                <a href="{{ route('blog.index') }}" class="btn btn-ghost">Ver todo el blog <span aria-hidden="true">&rarr;</span></a>
            </div>
            <div class="mt-12 grid gap-6 md:grid-cols-3">
                @forelse ($posts as $post)
                    <a href="{{ route('blog.show', $post) }}" class="card-soft reveal group overflow-hidden rounded-2xl transition-all duration-300 hover:-translate-y-1 hover:shadow-xl">
                        <div class="h-48 overflow-hidden bg-white/5">
                            <img src="{{ $post->image_url }}" alt="{{ $post->title }}" loading="lazy" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                        </div>
                        <div class="p-6">
                            <p class="text-[12px] font-bold text-[#22d3ee]">{{ $post->category }} <span class="font-normal text-[#93a8b7]">• {{ $post->published_at->format('d M, Y') }} • {{ $post->read_minutes }} min</span></p>
                            <h3 class="mt-3 font-display text-[20px] font-bold leading-snug text-white group-hover:text-[#d9f99d]">{{ $post->title }}</h3>
                            <p class="mt-3 line-clamp-2 text-[13px] leading-relaxed text-[#93a8b7]">{{ $post->excerpt }}</p>
                        </div>
                    </a>
                @empty
                    <p class="col-span-full text-center text-[#93a8b7]">Todavía no hay artículos publicados.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- ===================== CTA FINAL ===================== --}}
    <section class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
        <div class="reveal relative overflow-hidden rounded-3xl bg-gradient-to-r from-[#d9f99d] to-[#34d399] px-8 py-14 text-center sm:px-14">
            <div class="pointer-events-none absolute -left-14 -top-16 h-64 w-64 rounded-full bg-white/20 blur-2xl"></div>
            <div class="pointer-events-none absolute -bottom-20 -right-10 h-72 w-72 rounded-full bg-[#04121d]/10 blur-3xl"></div>
            <div class="relative">
                <h2 class="mx-auto max-w-2xl font-display text-[38px] font-bold leading-tight text-[#04121d] sm:text-[46px]">Dirige tu farmacia con confianza</h2>
                <p class="mx-auto mt-4 max-w-lg text-[15px] text-[#12324b]">Únete a las farmacias que simplifican su operación, reducen errores y cuidan cada lote con nuestra plataforma todo-en-uno.</p>
                <a href="{{ route('catalogo.index') }}" class="btn mt-8 bg-[#04121d] text-white hover:bg-[#0a2a3f]">Explorar catálogo <span aria-hidden="true">&rarr;</span></a>
            </div>
        </div>
    </section>
</x-layouts.marketing>