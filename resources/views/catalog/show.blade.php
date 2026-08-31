<x-layouts.marketing>
    <x-slot name="title">{{ $medicine->name }} | {{ config('site.brand') }}</x-slot>

    <section class="relative overflow-hidden pt-16">
        <div class="pointer-events-none absolute inset-0">
            <div class="absolute -top-24 right-[-6%] h-[380px] w-[380px] rounded-full bg-[#34d399]/10 blur-3xl"></div>
        </div>
        <div class="relative mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <nav class="text-[13px] text-[#93a8b7]">
                <a href="{{ route('catalogo.index') }}" class="hover:text-[#22d3ee]">Catálogo</a>
                @if ($medicine->category)
                    <span class="mx-2">/</span><span>{{ $medicine->category->name }}</span>
                @endif
            </nav>

            <div class="mt-8 grid gap-12 lg:grid-cols-2">
                <div class="overflow-hidden rounded-3xl border border-white/10 bg-white/5">
                    <img src="{{ $medicine->display_image_url }}" alt="{{ $medicine->name }}" class="h-[420px] w-full object-cover">
                </div>

                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#22d3ee]">{{ $medicine->category?->name ?? 'General' }}</p>
                    <h1 class="mt-3 font-display text-[38px] font-bold leading-tight text-white sm:text-[46px]">{{ $medicine->name }}</h1>
                    <p class="mt-5 text-[16px] leading-relaxed text-[#93a8b7]">{{ $medicine->description }}</p>

                    <div class="mt-6 space-y-3 text-[14px]">
                        <p><span class="font-semibold text-[#b9cdd9]">SKU:</span> <span class="text-[#93a8b7]">{{ $medicine->sku }}</span></p>
                        @if ($medicine->stock > 0)
                            <p>
                                <span class="font-semibold text-[#b9cdd9]">Disponibilidad:</span>
                                <span class="inline-flex items-center gap-2 text-[#6ee7b7]"><span class="h-2 w-2 rounded-full bg-[#34d399]"></span> En stock</span>
                            </p>
                        @else
                            <p><span class="font-semibold text-[#b9cdd9]">Disponibilidad:</span> <span class="text-[#fba8b5]">Agotado</span></p>
                        @endif
                        @if ($medicine->requires_prescription)
                            <p><span class="font-semibold text-[#b9cdd9]">Requisito:</span> <span class="text-[#fbbf24]">Venta con receta médica</span></p>
                        @endif
                    </div>

                    <p class="mt-8 text-[32px] font-bold text-[#d9f99d]">{{ bs_price($medicine->price) }}</p>

                    <div class="mt-8">
                        <a href="{{ route('catalogo.index') }}" class="btn btn-coral">Volver al catálogo</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if ($related->isNotEmpty())
        <section class="border-t border-white/10 bg-black/20">
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
                <h2 class="font-display text-[30px] font-bold text-white">Productos relacionados</h2>
                <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($related as $item)
                        <a href="{{ route('catalogo.show', $item) }}" class="card-soft group overflow-hidden rounded-2xl transition-all duration-300 hover:-translate-y-1 hover:shadow-xl">
                            <div class="h-40 overflow-hidden bg-white/5">
                                <img src="{{ $item->display_image_url }}" alt="{{ $item->name }}" loading="lazy" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                            </div>
                            <div class="p-5">
                                <h3 class="font-display text-[17px] font-bold leading-snug text-white group-hover:text-[#d9f99d]">{{ $item->name }}</h3>
                                <p class="mt-2 text-[15px] font-bold text-[#d9f99d]">{{ bs_price($item->price) }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layouts.marketing>
