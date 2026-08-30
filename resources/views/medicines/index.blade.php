<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-sm font-medium text-indigo-600">{{ __('Inventario') }}</p>
                <h2 class="text-xl font-semibold leading-tight text-slate-900">{{ __('Medicamentos') }}</h2>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('inventario.movements') }}" class="rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">{{ __('Movimientos') }}</a>
                <a href="{{ route('inventario.entries.create') }}" class="rounded-md bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-emerald-500">{{ __('Registrar entrada') }}</a>
                <a href="{{ route('inventario.exits.create') }}" class="rounded-md bg-rose-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-rose-500">{{ __('Registrar salida') }}</a>
                <a href="{{ route('medicamentos.create') }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">{{ __('Nuevo medicamento') }}</a>
            </div>
        </div>
    </x-slot>

    <div class="ag-page py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            @if (session('success')) <div class="rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div> @endif
            @if (session('error')) <div class="rounded-md border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">{{ session('error') }}</div> @endif

            <form method="GET" class="grid gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm md:grid-cols-[1fr_auto_auto_auto]">
                <input name="search" value="{{ $search }}" placeholder="{{ __('Buscar por nombre o SKU') }}" class="rounded-md border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <select name="status" class="rounded-md border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"><option value="">{{ __('Todos los estados') }}</option><option value="active" @selected($status === 'active')>{{ __('Activos') }}</option><option value="inactive" @selected($status === 'inactive')>{{ __('Inactivos') }}</option></select>
                <select name="stock" class="rounded-md border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"><option value="">{{ __('Todo el stock') }}</option><option value="low" @selected($stock === 'low')>{{ __('Stock bajo') }}</option><option value="expired" @selected($stock === 'expired')>{{ __('Caducados') }}</option></select>
                <button class="rounded-md bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">{{ __('Filtrar') }}</button>
            </form>

            @forelse ($medicines as $medicine)
                @if ($loop->first)
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @endif

                <div class="group relative overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm transition-all duration-300 hover:shadow-lg hover:border-indigo-300">
                    <!-- Imagen del medicamento -->
                    <div class="relative h-48 w-full overflow-hidden bg-gradient-to-br from-white/10 to-white/5">
                        <img 
                             src="{{ $medicine->display_image_url }}" 
                             alt="{{ $medicine->name }} - {{ $medicine->category?->name ?? __('Medicamento') }}" 
                             loading="lazy"
                             class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-110"
                             onerror="this.src='https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?auto=format&fit=crop&w=900&q=80'">
                        
                        <!-- Badge de estado -->
                        <div class="absolute top-3 right-3">
                            @if ($medicine->stock <= $medicine->minimum_stock)
                                <span class="inline-flex items-center rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-800">{{ __('Stock bajo') }}</span>
                            @elseif ($medicine->requires_prescription)
                                <span class="inline-flex items-center rounded-full bg-rose-100 px-3 py-1 text-xs font-semibold text-rose-800">{{ __('Receta') }}</span>
                            @else
                                <span class="inline-flex items-center rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-800">{{ __('Disponible') }}</span>
                            @endif
                        </div>

                        <!-- Categoría -->
                        <div class="absolute top-3 left-3">
                            <span class="inline-flex items-center rounded-full bg-indigo-100 px-3 py-1 text-xs font-medium text-indigo-700">{{ $medicine->category->name }}</span>
                        </div>
                    </div>

                    <!-- Contenido de la tarjeta -->
                    <div class="flex flex-col p-4">
                        <div class="mb-2 flex-1">
                            <p class="text-xs text-slate-500">{{ $medicine->sku }}</p>
                            <h3 class="mt-1 line-clamp-2 font-semibold text-slate-900 group-hover:text-indigo-600">
                                <a href="{{ route('medicamentos.show', $medicine) }}">{{ $medicine->name }}</a>
                            </h3>
                            <p class="mt-2 line-clamp-2 text-xs text-slate-600">{{ $medicine->description }}</p>
                        </div>

                        <!-- Precio y stock -->
                        <div class="mb-4 mt-3 space-y-2 border-t border-slate-100 pt-3">
                            <div class="flex items-center justify-between">
                                <span class="text-3xl font-bold text-indigo-600">{!! dbl_price($medicine->price, 'text-base font-normal text-slate-400') !!}</span>
                            </div>
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-slate-500">{{ __('Stock:') }}</span>
                                <span class="font-semibold {{ $medicine->stock <= $medicine->minimum_stock ? 'text-amber-700' : 'text-emerald-700' }}">
                                    {{ $medicine->stock }} {{ __('unidades') }}
                                </span>
                            </div>
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-slate-500">{{ __('Vence:') }}</span>
                                <span class="font-medium text-slate-700">{{ $medicine->expiration_date?->format('d/m/Y') ?: __('Sin fecha') }}</span>
                            </div>
                        </div>

                        <!-- Acciones -->
                        <div class="flex gap-2">
                            <a href="{{ route('medicamentos.show', $medicine) }}" class="flex-1 rounded-md bg-indigo-50 px-3 py-2 text-center text-xs font-medium text-indigo-600 hover:bg-indigo-100 transition-colors">
                                {{ __('Ver') }}
                            </a>
                            <a href="{{ route('medicamentos.edit', $medicine) }}" class="flex-1 rounded-md bg-white/10 px-3 py-2 text-center text-xs font-medium text-slate-200 hover:bg-white/20 transition-colors">
                                {{ __('Editar') }}
                            </a>
                        </div>
                    </div>
                </div>

                @if ($loop->last)
                    </div>
                @endif
            @empty
                <div class="rounded-xl border border-slate-200 bg-white p-12 text-center shadow-sm">
                    <svg class="mx-auto h-12 w-12 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                    </svg>
                    <p class="mt-4 text-slate-500">{{ __('No hay medicamentos que coincidan con los filtros.') }}</p>
                </div>
            @endforelse

            @if ($medicines->hasPages())
                <div class="flex justify-center">{{ $medicines->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
