<x-layouts.marketing>
    <x-slot name="title">{{ $post->title }} | {{ config('site.brand') }}</x-slot>

    <section class="relative overflow-hidden pt-16">
        <div class="pointer-events-none absolute inset-0">
            <div class="absolute -top-24 left-1/4 h-[360px] w-[360px] rounded-full bg-[#d8e86e]/40 blur-3xl"></div>
        </div>
        <div class="relative mx-auto max-w-4xl px-4 py-16 sm:px-6 lg:px-8">
            <nav class="text-[13px] text-[#58727d]">
                <a href="{{ route('blog.index') }}" class="hover:text-[#f2835d]">Blog</a> <span class="mx-2">/</span>
                <span class="text-[#123b55]">{{ $post->category }}</span>
            </nav>
            <h1 class="mt-5 font-display text-[38px] font-bold leading-[1.08] sm:text-[50px]">{{ $post->title }}</h1>
            <p class="mt-5 flex flex-wrap items-center gap-x-4 gap-y-2 text-[14px] text-[#58727d]">
                <span class="font-bold text-[#123b55]">{{ $post->author }}</span>
                <span>•</span><span>{{ $post->published_at->format('d M, Y') }}</span>
                <span>•</span><span>{{ $post->read_minutes }} min de lectura</span>
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-4xl px-4 pb-12 sm:px-6 lg:px-8">
        <div class="overflow-hidden rounded-3xl">
            <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="h-[380px] w-full object-cover">
        </div>
    </section>

    <section class="mx-auto max-w-3xl px-4 pb-20 sm:px-6 lg:px-8">
        @if ($post->excerpt)
            <p class="font-display text-[22px] leading-relaxed text-[#123b55]">{{ $post->excerpt }}</p>
        @endif
        <div class="prose-site mt-6">{!! Str::markdown($post->body) !!}</div>
    </section>

    @if ($related->isNotEmpty())
        <section class="border-t border-[#123b55]/10 bg-[#fbfaf6]">
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
                <h2 class="font-display text-[30px] font-bold">Sigue leyendo</h2>
                <div class="mt-8 grid gap-6 md:grid-cols-3">
                    @foreach ($related as $relatedPost)
                        <a href="{{ route('blog.show', $relatedPost) }}" class="card-soft group overflow-hidden rounded-2xl transition-all duration-300 hover:-translate-y-1 hover:shadow-xl">
                            <div class="h-40 overflow-hidden bg-[#b9dfdf]">
                                <img src="{{ $relatedPost->image_url }}" alt="{{ $relatedPost->title }}" loading="lazy" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                            </div>
                            <div class="p-6">
                                <p class="text-[12px] font-bold text-[#f2835d]">{{ $relatedPost->category }}</p>
                                <h3 class="mt-2 font-display text-[18px] font-bold leading-snug group-hover:text-[#f2835d]">{{ $relatedPost->title }}</h3>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="reveal rounded-3xl bg-[#123b55] px-8 py-12 text-center text-white">
            <h2 class="font-display text-[32px] font-bold leading-tight">Explora el catálogo de {{ config('site.brand') }}</h2>
            <p class="mx-auto mt-3 max-w-md text-[15px] text-[#c2d2d5]">Lleva lo que acabas de aprender a tu farmacia.</p>
            <a href="{{ route('catalogo.index') }}" class="btn btn-coral mt-8">Ver catálogo</a>
        </div>
    </section>
</x-layouts.marketing>