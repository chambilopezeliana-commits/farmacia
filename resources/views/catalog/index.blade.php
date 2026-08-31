<x-layouts.marketing>
    <x-slot name="title">Catálogo de medicamentos | {{ config('site.brand') }}</x-slot>

    <section class="relative overflow-hidden pt-16">
        <div class="pointer-events-none absolute inset-0">
            <div class="absolute -top-24 right-[-6%] h-[380px] w-[380px] rounded-full bg-[#34d399]/10 blur-3xl"></div>
        </div>
        <div class="relative mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <p class="eyebrow">Catálogo de productos</p>
            <h1 class="mt-5 font-display text-[42px] font-bold leading-[1.05] sm:text-[54px]">Descubre nuestros <em class="not-italic text-[#d9f99d]">medicamentos</em></h1>
            <p class="mt-6 max-w-xl text-[16px] leading-relaxed text-[#93a8b7]">Explora los productos disponibles en nuestra farmacia y encuentra lo que necesitas.</p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 pb-20 sm:px-6 lg:px-8">
        <form method="GET" action="{{ route('catalogo.index') }}" class="mb-10 flex flex-col gap-4 md:flex-row md:items-center">
            <div class="flex-1">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Buscar por nombre, descripción o SKU..."
                    class="w-full rounded-xl border border-white/15 bg-white/5 px-4 py-3 text-[14px] text-white placeholder-[#93a8b7] outline-none focus:border-[#22d3ee]">
            </div>
            <select name="category" class="rounded-xl border border-white/15 bg-white/5 px-4 py-3 text-[14px] text-white outline-none focus:border-[#22d3ee]">
                <option value="" class="bg-[#0a1f31]">Todas las categorías</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" class="bg-[#0a1f31]" @selected(request('category') == $category->id)>
                        {{ $category->name }} ({{ $category->medicines_count }})
                    </option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-coral">Filtrar</button>
            @if (request()->has('q') || request()->has('category'))
                <a href="{{ route('catalogo.index') }}" class="btn btn-ghost">Limpiar</a>
            @endif
        </form>

        @if ($medicines->isEmpty())
            <div class="rounded-2xl border border-white/10 bg-white/5 p-16 text-center">
                <p class="font-display text-[22px] text-white">No encontramos productos con esos criterios.</p>
                <p class="mt-2 text-[14px] text-[#93a8b7]">Prueba con otro término o revisa todas las categorías.</p>
            </div>
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @foreach ($medicines as $medicine)
                    <a href="{{ route('catalogo.show', $medicine) }}" class="card-soft group overflow-hidden rounded-2xl transition-all duration-300 hover:-translate-y-1 hover:shadow-xl">
                        <div class="relative h-48 overflow-hidden">
                            <img src="{{ $medicine->display_image_url }}" alt="{{ $medicine->name }}" loading="lazy" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#04121d]/90 to-transparent"></div>
                            @if ($medicine->requires_prescription)
                                <span class="absolute bottom-3 left-3 rounded-full bg-[#fbbf24]/90 px-3 py-1 text-[11px] font-bold text-[#04121d]">Requiere receta</span>
                            @endif
                        </div>
                        <div class="p-6">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-[#22d3ee]">{{ $medicine->category?->name ?? 'General' }}</p>
                            <h3 class="mt-2 font-display text-[19px] font-bold leading-snug text-white group-hover:text-[#d9f99d]">{{ $medicine->name }}</h3>
                            <p class="mt-2 line-clamp-2 text-[13px] leading-relaxed text-[#93a8b7]">{{ $medicine->description }}</p>
                            <p class="mt-4 text-[20px] font-bold text-[#d9f99d]">{{ bs_price($medicine->price) }}</p>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-12">
                {{ $medicines->links() }}
            </div>
        @endif
    </section>
</x-layouts.marketing>
