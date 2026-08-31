<x-layouts.marketing>
    <x-slot name="title">Nosotros | {{ config('site.brand') }}</x-slot>

    <section class="relative overflow-hidden pt-16">
        <div class="pointer-events-none absolute inset-0">
            <div class="absolute -top-24 right-[-6%] h-[400px] w-[400px] rounded-full bg-[#b9dfdf]/60 blur-3xl"></div>
        </div>
        <div class="relative mx-auto max-w-3xl px-4 py-16 text-center sm:px-6 lg:px-8">
            <p class="eyebrow justify-center">Nosotros</p>
            <h1 class="mt-5 font-display text-[42px] font-bold leading-[1.05] sm:text-[54px]">Cuidamos la operación de quienes <em class="not-italic text-[#f2835d]">cuidan</em> la salud</h1>
            <p class="mx-auto mt-6 max-w-lg text-[16px] leading-relaxed text-[#58727d]">Somos un equipo convencido de que la tecnología correcta hace que una farmacia funcione mejor: menos errores, menos pérdidas y más atención para tus clientes.</p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 pb-20 sm:px-6 lg:px-8">
        <div class="grid items-center gap-14 lg:grid-cols-2">
            <div class="reveal">
                <div class="relative rounded-[46%_54%_42%_58%/44%_42%_58%_56%] bg-[#d8e86e]/60 p-2">
                    <div class="overflow-hidden rounded-[inherit]">
                        <img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&w=1000&q=85" alt="Equipo de trabajo" class="h-[400px] w-full object-cover">
                    </div>
                </div>
            </div>
            <div class="reveal">
                <p class="eyebrow">Nuestra historia</p>
                <h2 class="mt-4 font-display text-[34px] font-bold leading-tight">Nacimos del mostrador</h2>
                <p class="mt-6 leading-relaxed text-[#58727d]">Conocimos de cerca las farmacias: filas, cuadernos, facturas a mano y vencimientos olvidados. Vimos cómo un buen software ahorraba horas y evitaba pérdidas, pero también vimos precios que no tenían sentido.</p>
                <p class="mt-4 leading-relaxed text-[#58727d]">Decidimos construir una alternativa simple, honesta y accesible: todas las funciones incluidas, sin cargos ocultos y con soporte real de personas.</p>
            </div>
        </div>
    </section>

    <section class="border-y border-[#123b55]/10 bg-[#fbfaf6]">
        <div class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <p class="eyebrow justify-center">Valores</p>
                <h2 class="mt-4 font-display text-[38px] font-bold leading-tight sm:text-[46px]">Lo que nos mueve</h2>
            </div>
            <div class="mt-14 grid gap-6 md:grid-cols-3">
                @foreach ([
                    ['Sencillez', 'Todo lo que no sobra se eliminó. La única magia de Farmacia Vital es que funciona simple.', 'sparkle'],
                    ['Confianza', 'Tus datos, tu inventario y tus cuentas siempre seguros, con respaldos automáticos.', 'shield'],
                    ['Cercanía', 'Soporte real, en tu idioma, cuando lo necesitas. No bots ni laberintos.', 'chat'],
                ] as $value)
                    <div class="card-soft reveal rounded-2xl p-8 text-center">
                        <span class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-[#d8eee4] text-[#04121d]">@include('marketing.partials.icon', ['icon' => $value[2], 'class' => 'h-7 w-7'])</span>
                        <h3 class="mt-5 font-display text-[22px] font-bold">{{ $value[0] }}</h3>
                        <p class="mt-3 text-[14px] leading-relaxed text-[#58727d]">{{ $value[1] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
        <div class="reveal grid gap-8 lg:grid-cols-2">
            <div>
                <p class="eyebrow">Números que respaldan</p>
                <h2 class="mt-4 font-display text-[38px] font-bold leading-tight sm:text-[46px]">Una comunidad en crecimiento</h2>
            </div>
            <div class="grid grid-cols-2 gap-6">
                @foreach (config('site.stats') as $stat)
                    <div class="card-soft rounded-2xl p-6">
                        <p class="font-display text-[40px] font-bold leading-none"><span data-counter="{{ $stat['value'] }}" data-suffix="{{ $stat['suffix'] }}">0{{ $stat['suffix'] }}</span></p>
                        <p class="mt-2 text-[12px] font-bold uppercase tracking-wider text-[#58727d]">{{ $stat['label'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="border-t border-[#123b55]/10 bg-[#fbfaf6]">
        <div class="mx-auto max-w-7xl px-4 py-20 text-center sm:px-6 lg:px-8">
            <h2 class="mx-auto max-w-2xl font-display text-[38px] font-bold leading-tight sm:text-[46px]">¿Hablamos?</h2>
            <p class="mx-auto mt-4 max-w-md text-[#58727d]">Cuéntanos sobre tu farmacia y te mostramos cómo podemos ayudarte.</p>
            <div class="mt-8 flex flex-wrap justify-center gap-4">
                <a href="{{ route('web.contact') }}" class="btn btn-coral">Contáctanos</a>
                <a href="{{ route('catalogo.index') }}" class="btn btn-ink">Ver catálogo</a>
            </div>
        </div>
    </section>
</x-layouts.marketing>