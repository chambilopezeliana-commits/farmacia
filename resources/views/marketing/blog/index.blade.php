<x-layouts.marketing>
    <x-slot name="title">Blog | {{ config('site.brand') }}</x-slot>

    <section class="relative overflow-hidden pt-16">
        <div class="pointer-events-none absolute inset-0">
            <div class="absolute -top-24 right-[-8%] h-[380px] w-[380px] rounded-full bg-[#b9dfdf]/50 blur-3xl"></div>
        </div>
        <div class="relative mx-auto max-w-3xl px-4 py-16 text-center sm:px-6 lg:px-8">
            <p class="eyebrow justify-center">Blog</p>
            <h1 class="mt-5 font-display text-[42px] font-bold leading-[1.05] sm:text-[54px]">Ideas y consejos para tu farmacia</h1>
            <p class="mx-auto mt-6 max-w-md text-[16px] leading-relaxed text-[#58727d]">Aprende a facturar mejor, proteger tu inventario y hacer crecer tu negocio.</p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 pb-20 sm:px-6 lg:px-8">
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($posts as $post)
                <a href="{{ route('blog.show', $post) }}" class="card-soft reveal group overflow-hidden rounded-2xl transition-all duration-300 hover:-translate-y-1 hover:shadow-xl">
                    <div class="h-48 overflow-hidden bg-[#b9dfdf]">
                        <img src="{{ $post->image_url }}" alt="{{ $post->title }}" loading="lazy" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                    </div>
                    <div class="p-7">
                        <p class="text-[12px] font-bold text-[#f2835d]">{{ $post->category }} <span class="font-normal text-[#58727d]">• {{ $post->published_at->format('d M, Y') }} • {{ $post->read_minutes }} min</span></p>
                        <h2 class="mt-3 font-display text-[21px] font-bold leading-snug group-hover:text-[#f2835d]">{{ $post->title }}</h2>
                        <p class="mt-3 line-clamp-3 text-[14px] leading-relaxed text-[#58727d]">{{ $post->excerpt }}</p>
                        <span class="mt-5 inline-flex items-center gap-2 text-[13px] font-bold text-[#123b55] group-hover:text-[#f2835d]">Leer artículo <span aria-hidden="true">&rarr;</span></span>
                    </div>
                </a>
            @empty
                <p class="col-span-full py-20 text-center text-[#58727d]">Todavía no hay artículos publicados.</p>
            @endforelse
        </div>

        @if ($posts->hasPages())
            <div class="mt-12">
                {{ $posts->links() }}
            </div>
        @endif
    </section>
</x-layouts.marketing>