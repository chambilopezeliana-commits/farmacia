<footer class="bg-[#0f2f42] text-[#c2d2d5]">
    <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="grid gap-12 lg:grid-cols-[1.3fr_1fr_1fr_1.2fr]">
            <div>
                <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                    <span class="grid h-9 w-9 place-items-center rounded-[13px] rounded-bl-[4px] bg-[#d8e86e] text-[#04121d]">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" class="h-5 w-5"><path d="M12 5v14M5 12h14"/></svg>
                    </span>
                    <span class="text-[15px] font-bold uppercase tracking-[.08em] text-white">{{ config('site.brand') }}</span>
                </a>
                <p class="mt-5 max-w-xs text-[13px] leading-relaxed">Controla tu farmacia online: inventario por lotes (FEFO), punto de venta, medicamentos, clientes y usuarios con roles.</p>
                <div class="mt-6 flex gap-3">
                    <a href="{{ config('site.contact.social.facebook') }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="grid h-9 w-9 place-items-center rounded-full bg-white/10 transition-colors hover:bg-[#22d3ee]">
                        <svg viewBox="0 0 24 24" fill="currentColor" class="h-4 w-4"><path d="M13.5 21v-7h2.4l.4-3h-2.8V9.1c0-.9.3-1.5 1.6-1.5h1.3V4.9c-.3 0-1.1-.1-2.1-.1-2.1 0-3.5 1.3-3.5 3.6V11H8.4v3h2.4v7h2.7Z"/></svg>
                    </a>
                    <a href="{{ config('site.contact.social.instagram') }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="grid h-9 w-9 place-items-center rounded-full bg-white/10 transition-colors hover:bg-[#22d3ee]">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4"><rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.2" cy="6.8" r="1" fill="currentColor" stroke="none"/></svg>
                    </a>
                    <a href="{{ config('site.contact.social.linkedin') }}" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn" class="grid h-9 w-9 place-items-center rounded-full bg-white/10 transition-colors hover:bg-[#22d3ee]">
                        <svg viewBox="0 0 24 24" fill="currentColor" class="h-4 w-4"><path d="M6.5 8.5v12h-4v-12h4Zm-2-5.2a2.3 2.3 0 1 1 0 4.6 2.3 2.3 0 0 1 0-4.6ZM11 8.5h3.8v1.7h.1c.5-1 1.8-2 3.7-2 4 0 4.7 2.6 4.7 6v6.3h-4v-5.6c0-1.3 0-3-1.9-3s-2.2 1.5-2.2 3v5.6H11v-12Z"/></svg>
                    </a>
                    <a href="{{ config('site.contact.social.x') }}" target="_blank" rel="noopener noreferrer" aria-label="X" class="grid h-9 w-9 place-items-center rounded-full bg-white/10 transition-colors hover:bg-[#22d3ee]">
                        <svg viewBox="0 0 24 24" fill="currentColor" class="h-4 w-4"><path d="M17.5 3h3l-6.6 7.5L21.6 21h-5.9l-4.6-6-5.3 6H2.8l7-8L2.7 3h6l4.1 5.4L17.5 3Zm-1 16h1.7L7.6 4.7H5.8L16.5 19Z"/></svg>
                    </a>
                </div>
                <a href="{{ route('web.privacy') }}" class="mt-6 inline-block text-[12px] text-[#9db8c0] underline-offset-4 hover:underline">Política de privacidad</a>
            </div>

            <div>
                <h3 class="text-[11px] font-bold uppercase tracking-[.14em] text-[#d8e86e]">Enlaces rápidos</h3>
                <ul class="mt-5 space-y-3 text-[13px]">
                    <li><a href="{{ route('web.features') }}" class="hover:text-white">Funciones</a></li>
                    <li><a href="{{ route('web.pricing') }}" class="hover:text-white">Precios</a></li>
                    <li><a href="{{ route('catalogo.index') }}" class="hover:text-white">Ver catálogo</a></li>
                    <li><a href="{{ route('web.contact') }}" class="hover:text-white">Agenda una demo</a></li>
                    <li><a href="{{ route('web.faqs') }}" class="hover:text-white">Preguntas frecuentes</a></li>
                    <li><a href="{{ route('blog.index') }}" class="hover:text-white">Blog</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-[11px] font-bold uppercase tracking-[.14em] text-[#d8e86e]">Contacto</h3>
                <ul class="mt-5 space-y-3 text-[13px]">
                    <li class="flex gap-2"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4 shrink-0 text-[#22d3ee]"><path d="M12 21s7-5.5 7-11a7 7 0 1 0-14 0c0 5.5 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5"/></svg>{{ config('site.contact.address') }}</li>
                    <li class="flex gap-2"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4 shrink-0 text-[#22d3ee]"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.9a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.2-1.2a2 2 0 0 1 2.1-.5c.9.3 1.9.6 2.9.7a2 2 0 0 1 1.7 2Z"/></svg><a href="{{ config('site.contact.phone_href') }}" class="hover:text-white">{{ config('site.contact.phone') }}</a></li>
                    <li class="flex gap-2"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4 shrink-0 text-[#22d3ee]"><path d="M4 6h16a1 1 0 0 1 1 1v10a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1Z"/><path d="m3 7 8.2 5.2a1.5 1.5 0 0 0 1.6 0L21 7"/></svg><a href="{{ config('site.contact.email_href') }}" class="hover:text-white">{{ config('site.contact.email') }}</a></li>
                </ul>
                <div class="mt-6 flex flex-col gap-3">
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#d9f99d] px-4 py-3 text-[12px] font-bold text-[#04121d] transition-colors hover:bg-[#c8f07c]">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-5 w-5"><path d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-7.5A2.25 2.25 0 0 0 3 5.25v13.5A2.25 2.25 0 0 0 5.25 21h7.5A2.25 2.25 0 0 0 15.75 18.75V15m-9-3h12m0 0-3-3m3 3-3 3"/></svg>
                        <span>Entrar al panel de control</span>
                    </a>
                    <a href="{{ route('catalogo.index') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-white/10 px-4 py-3 text-[12px] font-semibold text-white ring-1 ring-white/20 transition-colors hover:bg-white/20">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-5 w-5"><path d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path d="M2 12c0 4.97 4.03 9 9 9s9-4.03 9-9-4.03-9-9-9-9 4.03-9 9Z"/></svg>
                        <span>Ver catálogo</span>
                    </a>
                </div>
            </div>

            <div>
                <h3 class="text-[11px] font-bold uppercase tracking-[.14em] text-[#d8e86e]">Suscríbete</h3>
                <p class="mt-5 text-[13px]">Recibe novedades y consejos para tu farmacia.</p>
                <form method="POST" action="{{ route('web.newsletter') }}" class="mt-4">
                    @csrf
                    <div class="flex overflow-hidden rounded-full bg-white/10 ring-1 ring-white/25 focus-within:ring-[#d8e86e]">
                        <input type="email" name="email" required placeholder="tu@correo.com" class="w-full bg-transparent px-4 py-3 text-[13px] text-white placeholder-[#9db8c0] outline-none">
                        <button class="shrink-0 bg-[#d8e86e] px-5 text-[13px] font-bold text-[#04121d] transition-colors hover:bg-[#e3f08a]">Ok</button>
                    </div>
                    @error('email')<p class="mt-2 text-[12px] text-[#f8b6a0]">{{ $message }}</p>@enderror
                </form>
            </div>
        </div>

        <div class="mt-14 grid gap-8 border-t border-white/10 pt-10 md:grid-cols-2">
            <div>
                <h4 class="text-[11px] font-bold uppercase tracking-[.14em] text-white">Software para farmacias</h4>
                <ul class="mt-4 grid grid-cols-2 gap-x-4 gap-y-2.5 text-[12px]">
                    @foreach (array_slice(config('site.regions'), 0, 6) as $region)
                        <li><a href="{{ route('web.region', $region['slug']) }}" class="text-[#9db8c0] hover:text-white">{{ $region['name'] }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div>
                <h4 class="text-[11px] font-bold uppercase tracking-[.14em] text-white">Más ubicaciones</h4>
                <ul class="mt-4 grid grid-cols-2 gap-x-4 gap-y-2.5 text-[12px]">
                    @foreach (array_slice(config('site.regions'), 6) as $region)
                        <li><a href="{{ route('web.region', $region['slug']) }}" class="text-[#9db8c0] hover:text-white">{{ $region['name'] }}</a></li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="mt-10 flex flex-wrap items-center justify-between gap-4 border-t border-white/10 pt-8 text-[12px] text-[#9db8c0]">
            <p>&copy; {{ date('Y') }} {{ config('site.brand') }}. Todos los derechos reservados.</p>
            <p>Desarrollado con dedicación para las farmacias que cuidan de ti.</p>
        </div>
    </div>
</footer>