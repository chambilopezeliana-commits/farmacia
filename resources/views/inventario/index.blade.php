<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-sm font-medium text-indigo-600">{{ __('Gestión de inventario') }}</p>
                <h2 class="text-xl font-semibold leading-tight text-slate-900">{{ __('Inventario') }}</h2>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('medicamentos.create') }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">{{ __('Agregar producto') }}</a>
                <a href="{{ route('medicamentos.index') }}" class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-600 shadow-sm hover:bg-slate-50">{{ __('Catálogo completo') }}</a>
                <a href="{{ route('inventario.entries.create') }}" class="rounded-md bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-emerald-500">{{ __('Registrar entrada') }}</a>
                <a href="{{ route('inventario.exits.create') }}" class="rounded-md bg-rose-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-rose-500">{{ __('Registrar salida') }}</a>
            </div>
        </div>
    </x-slot>

    <div class="ag-page py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            @if (session('success')) <div class="rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div> @endif
            @if (session('error')) <div class="rounded-md border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">{{ session('error') }}</div> @endif

            {{-- Sub-navegación del módulo --}}
            <nav class="flex flex-wrap gap-2">
                <a href="{{ route('inventario.index') }}" class="rounded-full bg-indigo-600 px-4 py-1.5 text-sm font-semibold text-white shadow-sm">{{ __('Productos') }}</a>
                <a href="{{ route('inventario.lotes') }}" class="rounded-full border border-slate-300 bg-white px-4 py-1.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">{{ __('Lotes') }}</a>
                <a href="{{ route('inventario.movements') }}" class="rounded-full border border-slate-300 bg-white px-4 py-1.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">{{ __('Movimientos') }}</a>
                <a href="{{ route('inventario.entries.create') }}" class="rounded-full border border-slate-300 bg-white px-4 py-1.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">{{ __('Entrada') }}</a>
                <a href="{{ route('inventario.exits.create') }}" class="rounded-full border border-slate-300 bg-white px-4 py-1.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">{{ __('Salida') }}</a>
            </nav>

            {{-- Accesos rápidos --}}
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <a href="{{ route('medicamentos.index') }}" class="group rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-indigo-300 hover:shadow-md">
                    <p class="text-sm font-medium text-slate-500">{{ __('Medicamentos') }}</p>
                    <p class="mt-1 text-2xl font-bold text-slate-900 group-hover:text-indigo-600">{{ $totalActive }}</p>
                    <p class="mt-1 text-xs text-slate-500">{{ __('activos en catálogo') }} · {{ number_format($totalUnits) }} {{ __('unidades') }}</p>
                </a>
                <a href="{{ route('inventario.lotes') }}" class="group rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-indigo-300 hover:shadow-md">
                    <p class="text-sm font-medium text-slate-500">{{ __('Lotes') }}</p>
                    <p class="mt-1 text-2xl font-bold text-slate-900 group-hover:text-indigo-600">{!! dbl_price($inventoryValue, 'text-lg font-normal text-slate-400') !!}</p>
                    <p class="mt-1 text-xs text-slate-500">{{ __('valor del inventario (costo)') }}</p>
                </a>
                <a href="{{ route('inventario.movements', ['type' => 'entry']) }}" class="group rounded-xl border border-emerald-200 bg-emerald-50/60 p-5 shadow-sm transition hover:border-emerald-400 hover:shadow-md">
                    <p class="text-sm font-medium text-emerald-700">{{ __('Entradas del mes') }}</p>
                    <p class="mt-1 text-2xl font-bold text-emerald-800 group-hover:text-emerald-600">+{{ number_format($entriesThisMonth) }}</p>
                    <p class="mt-1 text-xs text-emerald-600">{{ __('unidades recibidas') }}</p>
                </a>
                <a href="{{ route('inventario.movements', ['type' => 'exit']) }}" class="group rounded-xl border border-rose-200 bg-rose-50/60 p-5 shadow-sm transition hover:border-rose-400 hover:shadow-md">
                    <p class="text-sm font-medium text-rose-700">{{ __('Salidas del mes') }}</p>
                    <p class="mt-1 text-2xl font-bold text-rose-800 group-hover:text-rose-600">-{{ number_format($exitsThisMonth) }}</p>
                    <p class="mt-1 text-xs text-rose-600">{{ __('unidades despachadas') }}</p>
                </a>
            </div>

            {{-- Alertas --}}
            <div class="grid gap-4 sm:grid-cols-2">
                <a href="{{ route('medicamentos.index', ['stock' => 'low']) }}" class="group rounded-xl border border-amber-200 bg-amber-50/70 p-5 shadow-sm transition hover:border-amber-400 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-semibold text-amber-800">{{ __('Stock bajo') }}</p>
                        <span class="rounded-full bg-amber-200 px-2.5 py-0.5 text-xs font-bold text-amber-900">{{ $lowStock }}</span>
                    </div>
                    <p class="mt-2 text-xs text-amber-700">{{ __('Medicamentos por debajo o igual al stock mínimo registrado.') }}</p>
                </a>
                <a href="{{ route('medicamentos.index', ['stock' => 'expired']) }}" class="group rounded-xl border border-rose-200 bg-rose-50/70 p-5 shadow-sm transition hover:border-rose-400 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-semibold text-rose-800">{{ __('Caducados') }}</p>
                        <span class="rounded-full bg-rose-200 px-2.5 py-0.5 text-xs font-bold text-rose-900">{{ $expired }}</span>
                    </div>
                    <p class="mt-2 text-xs text-rose-700">{{ __('Medicamentos con fecha de caducidad vencida. Deben darse de baja.') }}</p>
                </a>
            </div>

            {{-- Productos (gestión de catálogo) --}}
            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
                    <div>
                        <h3 class="font-semibold text-slate-900">{{ __('Productos') }}</h3>
                        <p class="text-xs text-slate-500">{{ __('Agrega, modifica o elimina productos del catálogo.') }}</p>
                    </div>
                    <form method="GET" action="{{ route('inventario.index') }}" class="flex flex-wrap items-center gap-2">
                        <input type="search" name="search" value="{{ $search }}" placeholder="{{ __('Buscar por nombre o SKU…') }}"
                            class="rounded-md border border-slate-300 px-3 py-1.5 text-sm text-slate-700 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <select name="category_id" class="rounded-md border border-slate-300 px-3 py-1.5 text-sm text-slate-700 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">{{ __('Todas las categorías') }}</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected($categoryId == $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        <button class="rounded-md bg-slate-800 px-3 py-1.5 text-sm font-semibold text-white hover:bg-slate-700">{{ __('Filtrar') }}</button>
                        @if ($search !== '' || $categoryId > 0)
                            <a href="{{ route('inventario.index') }}" class="text-xs font-medium text-slate-500 hover:text-slate-700">{{ __('Limpiar') }}</a>
                        @endif
                    </form>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Producto') }}</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Categoría') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Stock') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Precio') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Acciones') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($products as $product)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-3">
                                        <p class="font-medium text-slate-900">{{ $product->name }}</p>
                                        <p class="text-xs text-slate-500">{{ $product->sku }}</p>
                                    </td>
                                    <td class="px-4 py-3 text-slate-600">{{ $product->category?->name ?: '—' }}</td>
                                    <td class="px-4 py-3 text-right">
                                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $product->stock <= $product->minimum_stock ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-700' }}">
                                            {{ $product->stock }} {{ __('uds') }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-right font-semibold text-slate-900">{!! dbl_price($product->price) !!}</td>
                                    <td class="px-4 py-3 text-right whitespace-nowrap">
                                        <a href="{{ route('medicamentos.show', $product) }}" class="inline-block rounded-md bg-indigo-50 px-2.5 py-1 text-xs font-medium text-indigo-600 hover:bg-indigo-100">{{ __('Ver') }}</a>
                                        <a href="{{ route('medicamentos.edit', $product) }}" class="inline-block rounded-md bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600 hover:bg-slate-200">{{ __('Editar') }}</a>
                                        <form method="POST" action="{{ route('medicamentos.destroy', $product) }}" class="inline" onsubmit="return confirm('{{ __('¿Eliminar este producto?') }}')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="rounded-md bg-rose-50 px-2.5 py-1 text-xs font-medium text-rose-600 hover:bg-rose-100">{{ __('Eliminar') }}</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-4 py-12 text-center text-slate-500">{{ __('No se encontraron productos con los filtros aplicados.') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($products->hasPages())
                    <div class="border-t border-slate-100 px-5 py-3">
                        {{ $products->links() }}
                    </div>
                @endif
            </section>

            <div class="grid gap-6 lg:grid-cols-2">
                {{-- Stock bajo --}}
                <section class="rounded-xl border border-slate-200 bg-white shadow-sm">
                    <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                        <h3 class="font-semibold text-slate-900">{{ __('Stock bajo') }}</h3>
                        <a href="{{ route('medicamentos.index', ['stock' => 'low']) }}" class="text-xs font-medium text-indigo-600 hover:text-indigo-500">{{ __('Ver todos') }}</a>
                    </div>
                    <div class="divide-y divide-slate-100">
                        @forelse ($lowStockList as $medicine)
                            <a href="{{ route('medicamentos.show', $medicine) }}" class="flex items-center justify-between px-5 py-3 hover:bg-slate-50">
                                <div>
                                    <p class="text-sm font-medium text-slate-900">{{ $medicine->name }}</p>
                                    <p class="text-xs text-slate-500">{{ $medicine->sku }}</p>
                                </div>
                                <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-800">{{ $medicine->stock }} / mín. {{ $medicine->minimum_stock }}</span>
                            </a>
                        @empty
                            <p class="px-5 py-8 text-center text-sm text-slate-500">{{ __('No hay medicamentos con stock bajo.') }}</p>
                        @endforelse
                    </div>
                </section>

                {{-- Próximos a vencer --}}
                <section class="rounded-xl border border-slate-200 bg-white shadow-sm">
                    <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                        <h3 class="font-semibold text-slate-900">{{ __('Próximos a vencer') }} <span class="text-xs font-normal text-slate-500">(30 días)</span></h3>
                        <a href="{{ route('inventario.lotes', ['status' => 'por-vencer']) }}" class="text-xs font-medium text-indigo-600 hover:text-indigo-500">{{ __('Ver lotes') }}</a>
                    </div>
                    <div class="divide-y divide-slate-100">
                        @forelse ($expiringSoon as $batch)
                            <a href="{{ route('medicamentos.show', $batch->medicine) }}" class="flex items-center justify-between px-5 py-3 hover:bg-slate-50">
                                <div>
                                    <p class="text-sm font-medium text-slate-900">{{ $batch->medicine->name }}</p>
                                    <p class="text-xs text-slate-500">{{ $batch->batch_number }} · {{ $batch->quantity }} {{ __('uds.') }}</p>
                                </div>
                                <span class="rounded-full bg-rose-100 px-2.5 py-0.5 text-xs font-semibold text-rose-700">{{ $batch->expiration_date->format('d/m/Y') }}</span>
                            </a>
                        @empty
                            <p class="px-5 py-8 text-center text-sm text-slate-500">{{ __('Ningún lote vence en los próximos 30 días.') }}</p>
                        @endforelse
                    </div>
                </section>
            </div>

            {{-- Últimos movimientos --}}
            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                    <h3 class="font-semibold text-slate-900">{{ __('Últimos movimientos') }}</h3>
                    <a href="{{ route('inventario.movements') }}" class="text-xs font-medium text-indigo-600 hover:text-indigo-500">{{ __('Ver historial') }}</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Fecha') }}</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Medicamento') }}</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Tipo') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Cantidad') }}</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Motivo') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($recentMovements as $movement)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-3 text-slate-700">{{ $movement->movement_date->format('d/m/Y H:i') }}</td>
                                    <td class="px-4 py-3">
                                        @if ($movement->medicine)
                                            <a href="{{ route('medicamentos.show', $movement->medicine) }}" class="font-medium text-slate-900 hover:text-indigo-600">{{ $movement->medicine->name }}</a>
                                            <span class="text-xs text-slate-500">{{ $movement->medicine->sku }}</span>
                                        @else
                                            <span class="text-slate-500">{{ __('Medicamento eliminado') }}</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        @if ($movement->type === 'entry')
                                            <span class="inline-flex items-center rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">{{ __('Entrada') }}</span>
                                        @else
                                            <span class="inline-flex items-center rounded-full bg-rose-100 px-2.5 py-0.5 text-xs font-semibold text-rose-700">{{ __('Salida') }}</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right font-semibold {{ $movement->type === 'entry' ? 'text-emerald-700' : 'text-rose-700' }}">
                                        {{ $movement->type === 'entry' ? '+' : '-' }}{{ $movement->quantity }}
                                    </td>
                                    <td class="px-4 py-3 text-slate-700">{{ \App\Helpers\InventoryHelper::reasonLabel($movement->reason) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-4 py-12 text-center text-slate-500">{{ __('Aún no hay movimientos registrados.') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>