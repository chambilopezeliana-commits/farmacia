<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div><p class="text-sm font-medium text-indigo-600">{{ __('Clientes') }}</p><h2 class="text-xl font-semibold leading-tight text-slate-900">{{ $cliente->nombre }}</h2></div>
            <div class="flex gap-3">
                <a href="{{ route('clientes.index') }}" class="rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">{{ __('Volver') }}</a>
                <a href="{{ route('clientes.edit', $cliente) }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">{{ __('Editar') }}</a>
            </div>
        </div>
    </x-slot>

    <div class="ag-page py-8">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">
            @if (session('error')) <div class="rounded-md border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">{{ session('error') }}</div> @endif

            <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    <div><p class="text-xs uppercase tracking-wide text-slate-500">{{ __('Documento') }}</p><p class="mt-1 font-semibold text-slate-900">{{ $cliente->documento ?: '—' }}</p></div>
                    <div><p class="text-xs uppercase tracking-wide text-slate-500">{{ __('Email') }}</p><p class="mt-1 font-semibold text-slate-900">{{ $cliente->email ?: '—' }}</p></div>
                    <div><p class="text-xs uppercase tracking-wide text-slate-500">{{ __('Teléfono') }}</p><p class="mt-1 font-semibold text-slate-900">{{ $cliente->telefono ?: '—' }}</p></div>
                    <div><p class="text-xs uppercase tracking-wide text-slate-500">{{ __('Estado') }}</p><p class="mt-1 font-semibold text-slate-900">{{ $cliente->activo ? __('Activo') : __('Inactivo') }}</p></div>
                </div>
            </section>

            <section class="rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-6 py-4"><h3 class="font-semibold text-slate-900">{{ __('Historial de ventas') }}</h3></div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100 text-sm">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Venta') }}</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Fecha') }}</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Método de pago') }}</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Estado') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Total') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($cliente->ventas as $venta)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-3 font-semibold text-slate-900"><a href="{{ route('ventas.show', $venta) }}" class="hover:text-indigo-600">{{ $venta->sale_number }}</a></td>
                                    <td class="px-4 py-3 text-slate-700">{{ $venta->created_at->format('d/m/Y H:i') }}</td>
                                    <td class="px-4 py-3 text-slate-700">{{ \App\Helpers\SaleHelper::paymentLabel($venta->payment_method) }}</td>
                                    <td class="px-4 py-3">
                                        @if ($venta->status === 'completed')
                                            <span class="inline-flex items-center rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">{{ __('Completada') }}</span>
                                        @else
                                            <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-600">{{ __('Anulada') }}</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right font-semibold text-slate-900">{!! dbl_price($venta->total) !!}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-4 py-10 text-center text-slate-500">{{ __('Este cliente aún no tiene ventas.') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>