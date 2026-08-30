<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-sm font-medium text-indigo-600">{{ __('Ventas') }}</p>
                <h2 class="text-xl font-semibold leading-tight text-slate-900">{{ __('Historial de ventas') }}</h2>
            </div>
            <a href="{{ route('ventas.create') }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">{{ __('Nueva venta') }}</a>
        </div>
    </x-slot>

    <div class="ag-page py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            @if (session('success')) <div class="rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div> @endif
            @if (session('error')) <div class="rounded-md border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">{{ session('error') }}</div> @endif

            <form method="GET" class="grid gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm md:grid-cols-[1fr_auto_auto]">
                <input name="search" value="{{ $search }}" placeholder="{{ __('Buscar por número o cliente') }}" class="rounded-md border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <select name="status" class="rounded-md border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">{{ __('Todos los estados') }}</option>
                    <option value="completed" @selected($status === 'completed')>{{ __('Completadas') }}</option>
                    <option value="cancelled" @selected($status === 'cancelled')>{{ __('Anuladas') }}</option>
                </select>
                <button class="rounded-md bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">{{ __('Filtrar') }}</button>
            </form>

            <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Venta') }}</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Fecha') }}</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Cliente') }}</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Responsable') }}</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Pago') }}</th>
                                <th class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Estado') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Total') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Acciones') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($sales as $sale)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-3 font-semibold text-slate-900">{{ $sale->sale_number }}</td>
                                    <td class="px-4 py-3 text-slate-700">{{ $sale->created_at->format('d/m/Y H:i') }}</td>
                                    <td class="px-4 py-3 text-slate-700">{{ $sale->customer_name ?: '—' }}</td>
                                    <td class="px-4 py-3 text-slate-700">{{ $sale->user?->name ?: '—' }}</td>
                                    <td class="px-4 py-3 text-slate-700">{{ \App\Helpers\SaleHelper::paymentLabel($sale->payment_method) }}</td>
                                    <td class="px-4 py-3 text-center">
                                        @if ($sale->status === 'completed')
                                            <span class="inline-flex items-center rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">{{ __('Completada') }}</span>
                                        @else
                                            <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-600">{{ __('Anulada') }}</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right font-semibold text-slate-900">{!! dbl_price($sale->total) !!}</td>
                                    <td class="px-4 py-3 text-right">
                                        <a href="{{ route('ventas.show', $sale) }}" class="rounded-md bg-indigo-50 px-3 py-1.5 text-xs font-medium text-indigo-600 hover:bg-indigo-100">{{ __('Ver') }}</a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="8" class="px-4 py-12 text-center text-slate-500">{{ __('No hay ventas registradas.') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($sales->hasPages())
                    <div class="border-t border-slate-100 px-4 py-3">{{ $sales->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>