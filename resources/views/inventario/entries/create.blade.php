<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-sm font-medium text-indigo-600">{{ __('Gestión de inventario') }}</p>
                <h2 class="text-xl font-semibold leading-tight text-slate-900">{{ __('Registrar entrada de inventario') }}</h2>
            </div>
            <a href="{{ route('inventario.movements') }}" class="rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">{{ __('Ver movimientos') }}</a>
        </div>
    </x-slot>

    <div class="ag-page py-8">
        <div class="mx-auto max-w-2xl space-y-6 px-4 sm:px-6 lg:px-8">
            @if (session('success')) <div class="rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div> @endif

            <form method="POST" action="{{ route('inventario.entries.store') }}" class="space-y-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                @csrf

                <div>
                    <x-input-label for="medicine_id" :value="__('Medicamento')" />
                    <select id="medicine_id" name="medicine_id" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500" required>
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

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <x-input-label for="quantity" :value="__('Cantidad')" />
                        <x-text-input id="quantity" name="quantity" type="number" min="1" class="mt-1 block w-full" :value="old('quantity')" required />
                        <x-input-error :messages="$errors->get('quantity')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="batch_number" :value="__('Número de lote')" />
                        <x-text-input id="batch_number" name="batch_number" class="mt-1 block w-full" placeholder="Ej: LOTE-2026-01" :value="old('batch_number')" />
                        <p class="mt-1 text-xs text-slate-500">{{ __('Si queda vacío se asignará un lote automático.') }}</p>
                        <x-input-error :messages="$errors->get('batch_number')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="purchase_price" :value="__('Costo por unidad (Bs)')" />
                        <x-text-input id="purchase_price" name="purchase_price" type="number" step="0.01" min="0" class="mt-1 block w-full" :value="old('purchase_price')" />
                        <x-input-error :messages="$errors->get('purchase_price')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="supplier_name" :value="__('Proveedor')" />
                        <x-text-input id="supplier_name" name="supplier_name" class="mt-1 block w-full" placeholder="Ej: Distribuidora Vital" :value="old('supplier_name')" />
                        <x-input-error :messages="$errors->get('supplier_name')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="expiration_date" :value="__('Fecha de caducidad')" />
                        <x-text-input id="expiration_date" name="expiration_date" type="date" min="{{ today()->format('Y-m-d') }}" class="mt-1 block w-full" :value="old('expiration_date')" />
                        <x-input-error :messages="$errors->get('expiration_date')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="reason" :value="__('Motivo de la entrada')" />
                        <select id="reason" name="reason" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500" required>
                            @foreach (\App\Helpers\InventoryHelper::entryReasons() as $value => $label)
                                <option value="{{ $value }}" @selected(old('reason', 'recepcion') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('reason')" class="mt-2" />
                    </div>
                </div>

                <div>
                    <x-input-label for="notes" :value="__('Notas')" />
                    <textarea id="notes" name="notes" rows="2" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500" placeholder="{{ __('Observaciones opcionales, número de factura, etc.') }}">{{ old('notes') }}</textarea>
                    <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                </div>

                <div class="flex justify-end gap-3 border-t border-slate-100 pt-4">
                    <a href="{{ route('inventario.index') }}" class="rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">{{ __('Cancelar') }}</a>
                    <button class="rounded-md bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-emerald-500">{{ __('Registrar entrada') }}</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>