<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-sm font-medium text-indigo-600">{{ __('Gestión de inventario') }}</p>
                <h2 class="text-xl font-semibold leading-tight text-slate-900">{{ __('Lotes de medicamentos') }}</h2>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('inventario.entries.create') }}" class="rounded-md bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-emerald-500">{{ __('Registrar entrada') }}</a>
                <a href="{{ route('medicamentos.index') }}" class="rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">{{ __('Medicamentos') }}</a>
            </div>
        </div>
    </x-slot>

    <div class="ag-page py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <form method="GET" class="grid gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm md:grid-cols-[1fr_auto_auto]">
                <input name="search" value="{{ $search }}" placeholder="{{ __('Buscar por lote, medicamento o SKU') }}" class="rounded-md border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <select name="status" class="rounded-md border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">{{ __('Todos los lotes') }}</option>
                    <option value="vigente" @selected($status === 'vigente')>{{ __('Vigentes') }}</option>
                    <option value="por-vencer" @selected($status === 'por-vencer')>{{ __('Por vencer') }}</option>
                    <option value="caducado" @selected($status === 'caducado')>{{ __('Caducados') }}</option>
                    <option value="agotado" @selected($status === 'agotado')>{{ __('Agotados') }}</option>
                </select>
                <button class="rounded-md bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">{{ __('Filtrar') }}</button>
            </form>

            <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Medicamento') }}</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Lote') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Cantidad') }}</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Caducidad') }}</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Proveedor') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Costo') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Acciones') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($batches as $batch)
                                @php
                                    $expired = $batch->expiration_date?->isBefore(today()) ?? false;
                                    $expiring = ! $expired && $batch->expiration_date?->isBefore(today()->addDays(30)) ?? false;
                                @endphp
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-3">
                                        <a href="{{ route('medicamentos.show', $batch->medicine) }}" class="font-medium text-slate-900 hover:text-indigo-600">{{ $batch->medicine->name }}</a>
                                        <span class="text-xs text-slate-500">{{ $batch->medicine->sku }}</span>
                                    </td>
                                    <td class="px-4 py-3 font-mono text-xs text-slate-700">{{ $batch->batch_number }}</td>
                                    <td class="px-4 py-3 text-right font-semibold {{ $batch->quantity === 0 ? 'text-slate-400' : 'text-slate-900' }}">{{ $batch->quantity }}</td>
                                    <td class="px-4 py-3">
                                        @if ($batch->expiration_date)
                                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold
                                                {{ $expired ? 'bg-rose-100 text-rose-700' : ($expiring ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-700') }}">
                                                {{ $batch->expiration_date->format('d/m/Y') }}
                                                @if ($expired) — {{ __('caducado') }} @elseif ($expiring) — {{ __('por vencer') }} @endif
                                            </span>
                                        @else
                                            <span class="text-slate-500">{{ __('Sin fecha') }}</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-slate-600">{{ $batch->supplier_name ?: '—' }}</td>
                                    <td class="px-4 py-3 text-right text-slate-700">{!! dbl_price($batch->purchase_price ?? 0) !!}</td>
                                    <td class="px-4 py-3 text-right">
                                        <a href="{{ route('inventario.entries.create', ['medicine_id' => $batch->medicine_id]) }}" class="inline-block rounded-md bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700 hover:bg-emerald-100">{{ __('Entrada') }}</a>
                                        <a href="{{ route('inventario.exits.create', ['medicine_id' => $batch->medicine_id]) }}" class="inline-block rounded-md bg-rose-50 px-2.5 py-1 text-xs font-medium text-rose-700 hover:bg-rose-100">{{ __('Salida') }}</a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="px-4 py-12 text-center text-slate-500">{{ __('No hay lotes que coincidan con los filtros.') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($batches->hasPages())
                    <div class="border-t border-slate-100 px-4 py-3">{{ $batches->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>