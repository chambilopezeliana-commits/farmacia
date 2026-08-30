<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-sm font-medium text-indigo-600">{{ __('Gestión de inventario') }}</p>
                <h2 class="text-xl font-semibold leading-tight text-slate-900">{{ __('Movimientos de inventario') }}</h2>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('inventario.entries.create') }}" class="rounded-md bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-emerald-500">{{ __('Registrar entrada') }}</a>
                <a href="{{ route('inventario.exits.create') }}" class="rounded-md bg-rose-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-rose-500">{{ __('Registrar salida') }}</a>
            </div>
        </div>
    </x-slot>

    <div class="ag-page py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            @if (session('success')) <div class="rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div> @endif

            <form method="GET" class="grid gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm lg:grid-cols-[1fr_auto_auto_auto_auto_auto]">
                <input name="search" value="{{ $search }}" placeholder="{{ __('Buscar por medicamento, SKU o motivo') }}" class="rounded-md border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <select name="type" class="rounded-md border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">{{ __('Todos los tipos') }}</option>
                    <option value="entry" @selected($type === 'entry')>{{ __('Entradas') }}</option>
                    <option value="exit" @selected($type === 'exit')>{{ __('Salidas') }}</option>
                </select>
                <input name="from" type="date" value="{{ $from }}" class="rounded-md border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <input name="to" type="date" value="{{ $to }}" class="rounded-md border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <button class="rounded-md bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">{{ __('Filtrar') }}</button>
                @if ($type !== '' || $search !== '' || $from !== '' || $to !== '')
                    <a href="{{ route('inventario.movements') }}" class="rounded-md border border-slate-300 px-4 py-2 text-center text-sm font-semibold text-slate-600 hover:bg-slate-50">{{ __('Limpiar') }}</a>
                @endif
            </form>

            <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Fecha') }}</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Medicamento') }}</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Lote') }}</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Tipo') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Cantidad') }}</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Motivo') }}</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Responsable') }}</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Notas') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($movements as $movement)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-3 whitespace-nowrap text-slate-700">{{ $movement->movement_date->format('d/m/Y H:i') }}</td>
                                    <td class="px-4 py-3">
                                        @if ($movement->medicine)
                                            <a href="{{ route('medicamentos.show', $movement->medicine) }}" class="font-medium text-slate-900 hover:text-indigo-600">{{ $movement->medicine->name }}</a>
                                            <span class="text-xs text-slate-500">{{ $movement->medicine->sku }}</span>
                                        @else
                                            <span class="text-slate-500">{{ __('Medicamento eliminado') }}</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-slate-600">{{ $movement->batch?->batch_number ?: '—' }}</td>
                                    <td class="px-4 py-3">
                                        @if ($movement->type === 'entry')
                                            <span class="inline-flex items-center rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">{{ __('Entrada') }}</span>
                                        @else
                                            <span class="inline-flex items-center rounded-full bg-rose-100 px-2.5 py-0.5 text-xs font-semibold text-rose-700">{{ __('Salida') }}</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right font-bold {{ $movement->type === 'entry' ? 'text-emerald-700' : 'text-rose-700' }}">
                                        {{ $movement->type === 'entry' ? '+' : '-' }}{{ $movement->quantity }}
                                    </td>
                                    <td class="px-4 py-3 text-slate-700">{{ \App\Helpers\InventoryHelper::reasonLabel($movement->reason) }}</td>
                                    <td class="px-4 py-3 text-slate-600">{{ $movement->user?->name ?: '—' }}</td>
                                    <td class="px-4 py-3 max-w-xs">
                                        <p class="truncate text-slate-600" title="{{ $movement->notes }}">{{ $movement->notes ?: '—' }}</p>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="8" class="px-4 py-12 text-center text-slate-500">{{ __('No hay movimientos que coincidan con los filtros.') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($movements->hasPages())
                    <div class="border-t border-slate-100 px-4 py-3">{{ $movements->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>