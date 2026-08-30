<x-layouts.marketing>
    <x-slot name="title">Contacto | {{ config('site.brand') }}</x-slot>

    <section class="relative overflow-hidden pt-16">
        <div class="pointer-events-none absolute inset-0">
            <div class="absolute -top-20 right-[-6%] h-[380px] w-[380px] rounded-full bg-[#b9dfdf]/50 blur-3xl"></div>
        </div>
        <div class="relative mx-auto max-w-3xl px-4 py-16 text-center sm:px-6 lg:px-8">
            <p class="eyebrow justify-center">Contacto</p>
            <h1 class="mt-5 font-display text-[42px] font-bold leading-[1.05] sm:text-[54px]">Hablemos de tu farmacia</h1>
            <p class="mx-auto mt-6 max-w-md text-[16px] leading-relaxed text-[#58727d]">Déjanos tu mensaje y te responderemos a la brevedad. Estamos para ayudarte.</p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 pb-20 sm:px-6 lg:px-8">
        <div class="grid gap-12 lg:grid-cols-[1.2fr_.8fr]">
            <form method="POST" action="{{ route('web.contact.store') }}" class="card-soft space-y-5 rounded-2xl p-8" x-data="{ sent: false }">
                @csrf
                <input type="hidden" name="goto" value="">
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label class="text-[13px] font-bold" for="name">Nombre *</label>
                        <input id="name" name="name" value="{{ old('name') }}" required class="mt-2 w-full rounded-xl border-white/15 bg-white/5 px-4 py-3 text-[14px] outline-none transition-colors focus:border-[#22d3ee]" placeholder="Tu nombre">
                        @error('name')<p class="mt-1 text-[12px] text-rose-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="text-[13px] font-bold" for="email">Correo *</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required class="mt-2 w-full rounded-xl border-white/15 bg-white/5 px-4 py-3 text-[14px] outline-none transition-colors focus:border-[#22d3ee]" placeholder="tu@correo.com">
                        @error('email')<p class="mt-1 text-[12px] text-rose-600">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label class="text-[13px] font-bold" for="phone">Teléfono</label>
                        <input id="phone" name="phone" value="{{ old('phone') }}" class="mt-2 w-full rounded-xl border-white/15 bg-white/5 px-4 py-3 text-[14px] outline-none transition-colors focus:border-[#22d3ee]" placeholder="Opcional">
                    </div>
                    <div>
                        <label class="text-[13px] font-bold" for="subject">Asunto *</label>
                        <select id="subject" name="subject" required class="mt-2 w-full rounded-xl border-white/15 bg-white/5 px-4 py-3 text-[14px] outline-none transition-colors focus:border-[#22d3ee]">
                            <option value="">Selecciona</option>
                            @foreach (['Quiero una demo', 'Pregunta sobre precios', 'Quiero ser socio', 'Soporte', 'Otro'] as $option)
                                <option value="{{ $option }}" @selected(old('subject') === $option)>{{ $option }}</option>
                            @endforeach
                        </select>
                        @error('subject')<p class="mt-1 text-[12px] text-rose-600">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div>
                    <label class="text-[13px] font-bold" for="message">Mensaje *</label>
                    <textarea id="message" name="message" rows="5" required class="mt-2 w-full rounded-xl border-white/15 bg-white/5 px-4 py-3 text-[14px] outline-none transition-colors focus:border-[#22d3ee]" placeholder="Cuéntanos cómo podemos ayudarte">{{ old('message') }}</textarea>
                    @error('message')<p class="mt-1 text-[12px] text-rose-600">{{ $message }}</p>@enderror
                </div>
                <button class="btn btn-coral w-full">Enviar mensaje <span aria-hidden="true">&rarr;</span></button>
            </form>

            <div class="space-y-6">
                <div class="card-soft rounded-2xl p-8">
                    <h3 class="font-display text-[24px] font-bold">Información de contacto</h3>
                    <ul class="mt-6 space-y-5 text-[14px]">
                        <li class="flex gap-3"><span class="grid h-10 w-10 place-items-center rounded-xl bg-[#d8eee4] text-[#04121d]"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-5 w-5"><path d="M12 21s7-5.5 7-11a7 7 0 1 0-14 0c0 5.5 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><div><p class="font-bold">Dirección</p><p class="mt-1 text-[#58727d]">{{ config('site.contact.address') }}</p></div></li>
                        <li class="flex gap-3"><span class="grid h-10 w-10 place-items-center rounded-xl bg-[#d8eee4] text-[#04121d]"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-5 w-5"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.9a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.2-1.2a2 2 0 0 1 2.1-.5c.9.3 1.9.6 2.9.7a2 2 0 0 1 1.7 2Z"/></svg></span><div><p class="font-bold">Teléfono</p><p class="mt-1 text-[#58727d]"><a href="{{ config('site.contact.phone_href') }}" class="hover:text-[#f2835d]">{{ config('site.contact.phone') }}</a></p></div></li>
                        <li class="flex gap-3"><span class="grid h-10 w-10 place-items-center rounded-xl bg-[#d8eee4] text-[#04121d]"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-5 w-5"><path d="M4 6h16a1 1 0 0 1 1 1v10a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1Z"/><path d="m3 7 8.2 5.2a1.5 1.5 0 0 0 1.6 0L21 7"/></svg></span><div><p class="font-bold">Correo</p><p class="mt-1 text-[#58727d]"><a href="{{ config('site.contact.email_href') }}" class="hover:text-[#f2835d]">{{ config('site.contact.email') }}</a></p></div></li>
                    </ul>
                </div>
                <div class="rounded-2xl bg-[#123b55] p-8 text-white">
                    <h3 class="font-display text-[22px] font-bold">¿Prefieres hablar ya?</h3>
                    <p class="mt-3 text-[14px] leading-relaxed text-[#c2d2d5]">Escríbenos por WhatsApp y te atendemos en el momento. También puedes reservar una demostración en vivo.</p>
                    <a href="{{ config('site.contact.phone_href') }}" class="btn btn-white mt-6">Llamar ahora</a>
                </div>
            </div>
        </div>
    </section>
</x-layouts.marketing>