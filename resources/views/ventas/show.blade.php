<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-sm font-medium text-indigo-600">{{ __('Ventas') }}</p>
                <h2 class="text-xl font-semibold leading-tight text-slate-900">{{ $sale->sale_number }}</h2>
            </div>
            <div class="no-print flex flex-wrap gap-3">
                <a href="{{ route('ventas.index') }}" class="rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">{{ __('Volver') }}</a>
                <button onclick="window.print()" class="rounded-md bg-slate-800 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-slate-700">{{ __('Imprimir') }}</button>
                @if (auth()->user()->isAdmin() && $sale->status === 'completed')
                    <form method="POST" action="{{ route('ventas.destroy', $sale) }}" onsubmit="return confirm('{{ __('Anular esta venta? El stock será reintegrado al inventario.') }}')">
                        @csrf
                        @method('DELETE')
                        <button class="rounded-md bg-rose-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-rose-500">{{ __('Anular venta') }}</button>
                    </form>
                @endif
            </div>
        </div>
    </x-slot>

    @if (session('success')) <div class="no-print mx-auto mt-6 max-w-4xl px-4"><div class="rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div></div> @endif
    @if (session('error')) <div class="no-print mx-auto mt-6 max-w-4xl px-4"><div class="rounded-md border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">{{ session('error') }}</div></div> @endif

    <div class="ag-page py-8">
        <div class="mx-auto max-w-4xl space-y-6 px-4 sm:px-6 lg:px-8">
            <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <p class="text-sm font-semibold tracking-wide text-slate-900">{{ config('app.name') }}</p>
                        <p class="mt-1 text-sm text-slate-500">{{ $sale->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    <div class="text-right">
                        @if ($sale->status === 'completed')
                            <span class="inline-flex items-center rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">{{ __('Completada') }}</span>
                        @else
                            <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">{{ __('Anulada') }}</span>
                        @endif
                        <p class="mt-2 text-sm font-semibold text-slate-900">{{ $sale->sale_number }}</p>
                    </div>
                </div>

                <dl class="mt-6 grid gap-4 border-t border-slate-100 pt-6 text-sm sm:grid-cols-3">
                    <div><dt class="text-slate-500">{{ __('Cliente') }}</dt><dd class="mt-0.5 font-medium text-slate-900">{{ $sale->customer_name ?: '—' }}</dd></div>
                    <div><dt class="text-slate-500">{{ __('Responsable') }}</dt><dd class="mt-0.5 font-medium text-slate-900">{{ $sale->user?->name ?: '—' }}</dd></div>
                    <div><dt class="text-slate-500">{{ __('Método de pago') }}</dt><dd class="mt-0.5 font-medium text-slate-900">{{ \App\Helpers\SaleHelper::paymentLabel($sale->payment_method) }}</dd></div>
                </dl>
            </section>

            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100 text-sm">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Producto') }}</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('SKU') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Precio') }}</th>
                                <th class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Cant.') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Subtotal') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($sale->saleItems as $item)
                                <tr>
                                    <td class="px-4 py-3 font-medium text-slate-900">{{ $item->medicine?->name ?? __('Producto eliminado') }}</td>
                                    <td class="px-4 py-3 text-slate-500">{{ $item->medicine?->sku ?? '—' }}</td>
                                    <td class="px-4 py-3 text-right text-slate-700">{!! dbl_price($item->unit_price) !!}</td>
                                    <td class="px-4 py-3 text-center text-slate-700">{{ $item->quantity }}</td>
                                    <td class="px-4 py-3 text-right font-semibold text-slate-900">{!! dbl_price($item->subtotal) !!}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="space-y-1.5 border-t border-slate-100 bg-slate-50/60 px-6 py-5 text-sm sm:ml-auto sm:max-w-xs">
                    <div class="flex items-center justify-between"><span class="text-slate-500">{{ __('Subtotal') }}</span><span class="font-medium text-slate-800">{!! dbl_price($sale->subtotal) !!}</span></div>
                    <div class="flex items-center justify-between"><span class="text-slate-500">{{ __('Impuestos') }}</span><span class="font-medium text-slate-800">{!! dbl_price($sale->tax) !!}</span></div>
                    <div class="flex items-center justify-between border-t border-slate-200 pt-2 text-base"><span class="font-semibold text-slate-900">{{ __('Total') }}</span><span class="font-bold text-indigo-600">{!! dbl_price($sale->total) !!}</span></div>
                </div>
            </section>
        </div>
    </div>

    <style>
        @media print {
            nav, .no-print, footer { display: none !important; }
            body { background: white !important; }
            main, .min-h-\[calc\(100vh-9rem\)\] { background: white !important; padding: 0 !important; }
            .shadow-sm { box-shadow: none !important; }
        }
    </style>
</x-app-layout>