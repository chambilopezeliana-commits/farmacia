<x-layouts.marketing>
    <x-slot name="title">Socio | {{ config('site.brand') }}</x-slot>

    <section class="relative overflow-hidden pt-16">
        <div class="pointer-events-none absolute inset-0">
            <div class="absolute -top-20 left-[-8%] h-[380px] w-[380px] rounded-full bg-[#d8e86e]/40 blur-3xl"></div>
            <div class="absolute bottom-0 right-[-8%] h-[380px] w-[380px] rounded-full bg-[#b9dfdf]/50 blur-3xl"></div>
        </div>
        <div class="relative mx-auto max-w-3xl px-4 py-16 text-center sm:px-6 lg:px-8">
            <p class="eyebrow justify-center">Programa de socios</p>
            <h1 class="mt-5 font-display text-[42px] font-bold leading-[1.05] sm:text-[54px]">Crece con nosotros, refiere y gana</h1>
            <p class="mx-auto mt-6 max-w-lg text-[16px] leading-relaxed text-[#58727d]">¿Conoces farmacias que necesitan un mejor sistema? Conviértete en socio de {{ config('site.brand') }} y genera ingresos recurrentes por cada recomendación.</p>
            <a href="{{ route('web.contact') }}" class="btn btn-coral mt-8">Quiero ser socio</a>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 pb-20 sm:px-6 lg:px-8">
        <div class="grid gap-6 md:grid-cols-3">
            @foreach ([
                ['1. Registra', 'Cuéntanos quién eres y en qué zona ofreces soluciones a farmacias.', '1'],
                ['2. Refiere', 'Comparte con tu red de contactos el valor de un buen software.', '2'],
                ['3. Gana', 'Recibe una comisión recurrente por cada farmacia activa que refieras.', '3'],
            ] as $step)
                <div class="card-soft reveal rounded-2xl p-8">
                    <span class="grid h-12 w-12 place-items-center rounded-full bg-[#123b55] font-display text-2xl font-bold text-white">{{ $step[2] }}</span>
                    <h3 class="mt-5 font-display text-[22px] font-bold">{{ $step[0] }}</h3>
                    <p class="mt-3 text-[14px] leading-relaxed text-[#58727d]">{{ $step[1] }}</p>
                </div>
            @endforeach
        </div>

        <div class="mt-20 grid items-center gap-10 lg:grid-cols-2">
            <div class="reveal">
                <p class="eyebrow">Beneficios para socios</p>
                <h2 class="mt-4 font-display text-[34px] font-bold">Por qué ser socio</h2>
                <ul class="mt-6 space-y-4">
                    @foreach ([
                        'Comisiones recurrentes por cada farmacia activa',
                        'Materiales de venta listos para usar',
                        'Soporte dedicado para tus clientes',
                        'Entrenamiento gratuito del producto',
                        'Reportes de tus referidos en tiempo real',
                    ] as $benefit)
                        <li class="flex items-center gap-3 text-[15px] font-semibold">
                            <span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-[#d8e86e]"><svg viewBox="0 0 24 24" fill="none" stroke="#123b55" stroke-width="3" stroke-linecap="round" class="h-3.5 w-3.5"><path d="m5 13 4 4L19 7"/></svg></span>
                            {{ $benefit }}
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="reveal rounded-3xl bg-[#123b55] p-10 text-white">
                <h3 class="font-display text-[28px] font-bold">¿Eres distribuidor, contador o proveedor?</h3>
                <p class="mt-4 text-[15px] leading-relaxed text-[#c2d2d5]">Si ya visitas farmacias en tu día a día, tienes la oportunidad perfecta para sumar un ingreso extra con una herramienta que tus clientes agradecerán.</p>
                <a href="{{ route('web.contact') }}" class="btn btn-coral mt-8">Escríbenos para empezar</a>
            </div>
        </div>
    </section>
</x-layouts.marketing>