<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-sm font-medium text-indigo-600">{{ __('Inventario') }}</p>
                <h2 class="text-xl font-semibold leading-tight text-slate-900">{{ $medicine->name }}</h2>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('medicamentos.index') }}" class="rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">{{ __('Volver') }}</a>
                <a href="{{ route('inventario.entries.create', ['medicine_id' => $medicine->id]) }}" class="rounded-md bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-emerald-500">{{ __('Entrada') }}</a>
                <a href="{{ route('inventario.exits.create', ['medicine_id' => $medicine->id]) }}" class="rounded-md bg-rose-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-rose-500">{{ __('Salida') }}</a>
                <a href="{{ route('medicamentos.edit', $medicine) }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">{{ __('Editar') }}</a>
            </div>
        </div>
    </x-slot>

    <div class="ag-page py-8">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">
            <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    <div><p class="text-xs uppercase tracking-wide text-slate-500">{{ __('SKU') }}</p><p class="mt-1 font-semibold text-slate-900">{{ $medicine->sku }}</p></div>
                    <div><p class="text-xs uppercase tracking-wide text-slate-500">{{ __('Categoría') }}</p><p class="mt-1 font-semibold text-slate-900">{{ $medicine->category->name }}</p></div>
                    <div><p class="text-xs uppercase tracking-wide text-slate-500">{{ __('Precio') }}</p><p class="mt-1 font-semibold text-slate-900">{!! dbl_price($medicine->price) !!}</p></div>
                    <div>
                        <p class="text-xs uppercase tracking-wide text-slate-500">{{ __('Stock') }}</p>
                        <p class="mt-1 font-semibold text-slate-900">{{ $medicine->stock }} <span class="text-sm font-normal text-slate-500">/ mín. {{ $medicine->minimum_stock }}</span></p>
                    </div>
                </div>
                <div class="mt-8 border-t border-slate-100 pt-6">
                    <p class="text-xs uppercase tracking-wide text-slate-500">{{ __('Descripción') }}</p>
                    <p class="mt-2 whitespace-pre-line text-slate-700">{{ $medicine->description ?: __('Sin descripción registrada.') }}</p>
                </div>
            </section>

            {{-- Lotes --}}
            <section class="rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                    <h3 class="font-semibold text-slate-900">{{ __('Lotes') }}</h3>
                    <a href="{{ route('inventario.lotes', ['search' => $medicine->sku]) }}" class="text-xs font-medium text-indigo-600 hover:text-indigo-500">{{ __('Ver en lotes') }}</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Lote') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Cantidad') }}</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Caducidad') }}</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Proveedor') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Costo') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($medicine->batches as $batch)
                                @php
                                    $batchExpired = $batch->expiration_date?->isBefore(today()) ?? false;
                                @endphp
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-3 font-mono text-xs text-slate-700">{{ $batch->batch_number }}</td>
                                    <td class="px-4 py-3 text-right font-semibold text-slate-900">{{ $batch->quantity }}</td>
                                    <td class="px-4 py-3">
                                        @if ($batch->expiration_date)
                                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $batchExpired ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700' }}">{{ $batch->expiration_date->format('d/m/Y') }}</span>
                                        @else
                                            <span class="text-slate-500">{{ __('Sin fecha') }}</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-slate-600">{{ $batch->supplier_name ?: '—' }}</td>
                                    <td class="px-4 py-3 text-right text-slate-700">{!! dbl_price($batch->purchase_price ?? 0) !!}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">{{ __('Este medicamento no tiene lotes registrados.') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            {{-- Movimientos recientes --}}
            <section class="rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                    <h3 class="font-semibold text-slate-900">{{ __('Movimientos recientes') }}</h3>
                    <a href="{{ route('inventario.movements', ['search' => $medicine->sku]) }}" class="text-xs font-medium text-indigo-600 hover:text-indigo-500">{{ __('Ver historial') }}</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Fecha') }}</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Tipo') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Cantidad') }}</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Motivo') }}</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Responsable') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($medicine->inventoryMovements as $movement)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-3 text-slate-700">{{ $movement->movement_date->format('d/m/Y H:i') }}</td>
                                    <td class="px-4 py-3">
                                        @if ($movement->type === 'entry')
                                            <span class="inline-flex items-center rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">{{ __('Entrada') }}</span>
                                        @else
                                            <span class="inline-flex items-center rounded-full bg-rose-100 px-2.5 py-0.5 text-xs font-semibold text-rose-700">{{ __('Salida') }}</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right font-bold {{ $movement->type === 'entry' ? 'text-emerald-700' : 'text-rose-700' }}">{{ $movement->type === 'entry' ? '+' : '-' }}{{ $movement->quantity }}</td>
                                    <td class="px-4 py-3 text-slate-700">{{ \App\Helpers\InventoryHelper::reasonLabel($movement->reason) }}</td>
                                    <td class="px-4 py-3 text-slate-600">{{ $movement->user?->name ?: '—' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">{{ __('Sin movimientos registrados.') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="font-semibold text-slate-900">{{ __('Información adicional') }}</h3>
                <dl class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div><dt class="text-sm text-slate-500">{{ __('Caducidad') }}</dt><dd class="font-medium text-slate-800">{{ $medicine->expiration_date?->format('d/m/Y') ?: __('Sin fecha') }}</dd></div>
                    <div><dt class="text-sm text-slate-500">{{ __('Receta') }}</dt><dd class="font-medium text-slate-800">{{ $medicine->requires_prescription ? __('Requerida') : __('No requerida') }}</dd></div>
                </dl>
            </section>
        </div>
    </div>
</x-app-layout>