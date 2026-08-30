<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-sm font-medium text-indigo-600">{{ __('Gestión de inventario') }}</p>
                <h2 class="text-xl font-semibold leading-tight text-slate-900">{{ __('Registrar salida de inventario') }}</h2>
            </div>
            <a href="{{ route('inventario.movements') }}" class="rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">{{ __('Ver movimientos') }}</a>
        </div>
    </x-slot>

    <div class="ag-page py-8">
        <div class="mx-auto max-w-2xl space-y-6 px-4 sm:px-6 lg:px-8">
            @if (session('success')) <div class="rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div> @endif

            <form method="POST" action="{{ route('inventario.exits.store') }}" class="space-y-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm" x-data="{ stock: {{ $selectedMedicine?->stock ?? 0 }} }">
                @csrf

                <div>
                    <x-input-label for="medicine_id" :value="__('Medicamento')" />
                    <select id="medicine_id" name="medicine_id"
                            x-on:change="stock = $event.target.selectedOptions[0]?.dataset.stock ?? 0"
                            class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-rose-500 focus:ring-rose-500" required>
                        <option value="">{{ __('Selecciona un medicamento') }}</option>
                        @foreach ($medicines as $medicine)
                            <option value="{{ $medicine->id }}"
                                @selected(old('medicine_id', $selectedMedicine?->id) == $medicine->id)
                                data-stock="{{ $medicine->stock }}">
                                {{ $medicine->name }} — {{ $medicine->sku }}
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('medicine_id')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="quantity" :value="__('Cantidad')" />
                    <x-text-input id="quantity" name="quantity" type="number" min="1" class="mt-1 block w-full" :value="old('quantity')" required />
                    <p class="mt-1 text-xs text-slate-500">Stock disponible: <span class="font-semibold text-slate-700" x-text="stock">0</span> unidades</p>
                    <x-input-error :messages="$errors->get('quantity')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="reason" :value="__('Motivo de la salida')" />
                    <select id="reason" name="reason" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-rose-500 focus:ring-rose-500" required>
                        @foreach (\App\Helpers\InventoryHelper::exitReasons() as $value => $label)
                            <option value="{{ $value }}" @selected(old('reason', 'merma') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('reason')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="notes" :value="__('Notas')" />
                    <textarea id="notes" name="notes" rows="2" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-rose-500 focus:ring-rose-500" placeholder="{{ __('Observaciones opcionales del motivo.') }}">{{ old('notes') }}</textarea>
                    <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                </div>

                <div class="flex justify-end gap-3 border-t border-slate-100 pt-4">
                    <a href="{{ route('inventario.index') }}" class="rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">{{ __('Cancelar') }}</a>
                    <button class="rounded-md bg-rose-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-rose-500">{{ __('Registrar salida') }}</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>