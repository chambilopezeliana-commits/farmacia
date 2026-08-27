<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-sm font-medium text-indigo-600">{{ __('Inventario') }}</p>
                <h2 class="text-xl font-semibold leading-tight text-slate-900">{{ __('Medicamentos') }}</h2>
            </div>
            <a href="{{ route('medicines.create') }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">{{ __('Nuevo medicamento') }}</a>
        </div>
    </x-slot>

    <div class="min-h-[calc(100vh-9rem)] bg-slate-50 py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            @if (session('success')) <div class="rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div> @endif
            @if (session('error')) <div class="rounded-md border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">{{ session('error') }}</div> @endif

            <form method="GET" class="grid gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm md:grid-cols-[1fr_auto_auto_auto]">
                <input name="search" value="{{ $search }}" placeholder="{{ __('Buscar por nombre o SKU') }}" class="rounded-md border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <select name="status" class="rounded-md border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"><option value="">{{ __('Todos los estados') }}</option><option value="active" @selected($status === 'active')>{{ __('Activos') }}</option><option value="inactive" @selected($status === 'inactive')>{{ __('Inactivos') }}</option></select>
                <select name="stock" class="rounded-md border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"><option value="">{{ __('Todo el stock') }}</option><option value="low" @selected($stock === 'low')>{{ __('Stock bajo') }}</option><option value="expired" @selected($stock === 'expired')>{{ __('Caducados') }}</option></select>
                <button class="rounded-md bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">{{ __('Filtrar') }}</button>
            </form>

            <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500"><tr><th class="px-5 py-3">{{ __('Medicamento') }}</th><th class="px-5 py-3">{{ __('Categoría') }}</th><th class="px-5 py-3">{{ __('Precio') }}</th><th class="px-5 py-3">{{ __('Stock') }}</th><th class="px-5 py-3">{{ __('Vence') }}</th><th class="px-5 py-3 text-right">{{ __('Acciones') }}</th></tr></thead>
                        <tbody class="divide-y divide-slate-100">
                        @forelse ($medicines as $medicine)
                            <tr class="hover:bg-slate-50"><td class="px-5 py-4"><a class="font-semibold text-slate-900 hover:text-indigo-600" href="{{ route('medicines.show', $medicine) }}">{{ $medicine->name }}</a><p class="text-xs text-slate-500">{{ $medicine->sku }}</p></td><td class="px-5 py-4 text-slate-600">{{ $medicine->category->name }}</td><td class="px-5 py-4 text-slate-700">${{ number_format((float) $medicine->price, 2) }}</td><td class="px-5 py-4"><span class="font-semibold {{ $medicine->stock <= $medicine->minimum_stock ? 'text-amber-700' : 'text-emerald-700' }}">{{ $medicine->stock }}</span><span class="text-slate-400"> / mín. {{ $medicine->minimum_stock }}</span></td><td class="px-5 py-4 text-slate-600">{{ $medicine->expiration_date?->format('d/m/Y') ?: __('Sin fecha') }}</td><td class="px-5 py-4 text-right"><a href="{{ route('medicines.edit', $medicine) }}" class="font-medium text-indigo-600 hover:text-indigo-800">{{ __('Editar') }}</a></td></tr>
                        @empty
                            <tr><td colspan="6" class="px-5 py-10 text-center text-slate-500">{{ __('No hay medicamentos que coincidan con los filtros.') }}</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($medicines->hasPages()) <div class="border-t border-slate-200 px-5 py-4">{{ $medicines->links() }}</div> @endif
            </div>
        </div>
    </div>
</x-app-layout>
