<x-layouts.marketing>
    <x-slot name="title">Preguntas frecuentes | {{ config('site.brand') }}</x-slot>

    <section class="relative overflow-hidden pt-16">
        <div class="pointer-events-none absolute inset-0">
            <div class="absolute -top-24 left-1/4 h-[380px] w-[380px] rounded-full bg-[#d8e86e]/40 blur-3xl"></div>
        </div>
        <div class="relative mx-auto max-w-3xl px-4 py-16 text-center sm:px-6 lg:px-8">
            <p class="eyebrow justify-center">Preguntas frecuentes</p>
            <h1 class="mt-5 font-display text-[42px] font-bold leading-[1.05] sm:text-[54px]">Respondemos a todas tus dudas</h1>
            <p class="mx-auto mt-6 max-w-md text-[16px] leading-relaxed text-[#58727d]">Si no encuentras la respuesta, nuestro equipo está listo para ayudarte.</p>
        </div>
    </section>

    <section class="mx-auto max-w-3xl px-4 pb-20 sm:px-6 lg:px-8">
        @foreach (config('site.faqs') as $index => $faq)
            <div class="card-soft mb-4 overflow-hidden rounded-2xl" x-data="{ open: {{ $index === 0 ? 'true' : 'false' }} }">
                <button @click="open = !open" class="flex w-full items-center justify-between gap-4 px-6 py-5 text-left">
                    <span class="flex items-center gap-4 font-bold">
                        <span class="font-display text-[16px] text-[#f2835d]">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <span>{{ $faq['pregunta'] }}</span>
                    </span>
                    <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-[#d8eee4] text-[#04121d] transition-transform" :class="open ? 'rotate-180' : ''"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" class="h-4 w-4"><path d="m6 9 6 6 6-6"/></svg></span>
                </button>
                <div x-show="open" x-cloak class="accordion-enter px-6 pb-6 pl-[3.9rem] text-[14px] leading-relaxed text-[#58727d]">{{ $faq['respuesta'] }}</div>
            </div>
        @endforeach

        <div id="contact" class="reveal mt-14 rounded-3xl bg-[#123b55] p-10 text-center text-white">
            <h2 class="font-display text-[30px] font-bold">¿No encuentras lo que buscas?</h2>
            <p class="mx-auto mt-3 max-w-md text-[15px] text-[#c2d2d5]">Estamos aquí para ayudarte. Escríbenos y te respondemos lo antes posible.</p>
            <div class="mt-8 flex flex-wrap justify-center gap-4">
                <a href="{{ route('web.contact') }}" class="btn btn-coral">Contáctanos</a>
                <a href="{{ route('catalogo.index') }}" class="btn btn-white">Ver catálogo</a>
            </div>
        </div>
    </section>
</x-layouts.marketing>