<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-sm font-medium text-indigo-600">{{ __('Ventas') }}</p>
                <h2 class="text-xl font-semibold leading-tight text-slate-900">{{ __('Nueva venta') }}</h2>
            </div>
            <a href="{{ route('ventas.index') }}" class="rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">{{ __('Volver') }}</a>
        </div>
    </x-slot>

    @push('scripts')
        <script>
            window.__medicines = @js($medicineIds->map(fn ($m) => [
                'id' => $m->id,
                'sku' => $m->sku,
                'name' => $m->name,
                'price' => (float) $m->price,
                'stock' => (int) $m->stock,
            ])->values());
            window.__categories = @js($categories->map(fn ($c) => ['id' => $c->id, 'name' => $c->name])->values());
            window.__taxRate = @js((float) config('site.sales.tax_rate', 0));

            function puntoDeVenta() {
                return {
                    medicines: window.__medicines,
                    items: [],
                    selectedId: '',
                    qty: 1,
                    taxRate: window.__taxRate,
                    view: 'existing',
                    newForm: { name: '', price: '', quantity: 1, sku: '', category_id: '', expiration_date: '' },

                    get selected() {
                        return this.medicines.find((m) => String(m.id) === String(this.selectedId)) || null;
                    },

                    switchView(v) {
                        this.view = v;
                        this.selectedId = '';
                        this.qty = 1;
                    },

                    addItem() {
                        if (!this.selected) return;

                        const qty = Math.max(1, Math.floor(Number(this.qty) || 1));
                        const existing = this.items.find((i) => i.medicine_id === this.selected.id);

                        if (existing) {
                            existing.quantity = Math.min(this.selected.stock, existing.quantity + qty);
                            existing.stock = this.selected.stock;
                        } else {
                            this.items.push({
                                is_new: false,
                                medicine_id: this.selected.id,
                                name: this.selected.name,
                                sku: this.selected.sku,
                                price: Number(this.selected.price),
                                stock: this.selected.stock,
                                quantity: Math.min(this.selected.stock, qty),
                            });
                        }

                        this.qty = 1;
                        this.selectedId = '';
                    },

                    addNewItem() {
                        const name = this.newForm.name.trim();
                        const price = Number(this.newForm.price) || 0;

                        if (!name || price <= 0) return;

                        const qty = Math.max(1, Math.floor(Number(this.newForm.quantity) || 1));

                        this.items.push({
                            is_new: true,
                            name,
                            price,
                            quantity: qty,
                            sku: this.newForm.sku.trim(),
                            category_id: this.newForm.category_id,
                            expiration_date: this.newForm.expiration_date || '',
                        });

                        this.newForm = { name: '', price: '', quantity: 1, sku: '', category_id: '', expiration_date: '' };
                    },

                    removeItem(index) {
                        this.items.splice(index, 1);
                    },

                    get subtotal() {
                        return this.items.reduce((sum, i) => sum + i.price * i.quantity, 0);
                    },

                    get taxAmount() {
                        return Math.round(this.subtotal * (this.taxRate / 100) * 100) / 100;
                    },

                    get total() {
                        return Math.round((this.subtotal + this.taxAmount) * 100) / 100;
                    },
                };
            }
        </script>
    @endpush

    <div class="ag-page py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if ($errors->any())
                <div class="mb-6 rounded-md border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                    <ul class="list-inside list-disc">
                        @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('ventas.store') }}" x-data="puntoDeVenta" class="grid gap-6 lg:grid-cols-5">
                @csrf

                <div class="space-y-6 lg:col-span-3">
                    <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <h3 class="font-semibold text-slate-900">{{ __('Añadir producto') }}</h3>
                            @if (auth()->user()->isAdmin())
                                <div class="flex rounded-lg border border-slate-200 p-0.5 text-sm font-semibold">
                                    <button type="button" @click="switchView('existing')" :class="view === 'existing' ? 'bg-indigo-600 text-white' : 'text-slate-600 hover:bg-slate-100'" class="rounded-md px-3 py-1.5">
                                        {{ __('Del catálogo') }}
                                    </button>
                                    <button type="button" @click="switchView('new')" :class="view === 'new' ? 'bg-indigo-600 text-white' : 'text-slate-600 hover:bg-slate-100'" class="rounded-md px-3 py-1.5">
                                        + {{ __('Producto nuevo') }}
                                    </button>
                                </div>
                            @endif
                        </div>

                        {{-- Producto del catálogo --}}
                        <div x-show="view === 'existing'" class="mt-4 grid gap-3 sm:grid-cols-[1fr_120px_auto] sm:items-end">
                            <div>
                                <x-input-label for="medicine_id" :value="__('Medicamento')" />
                                <select id="medicine_id" x-model="selectedId" class="mt-1 block w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="">{{ __('Selecciona un medicamento') }}</option>
                                    <template x-for="m in medicines" :key="m.id">
                                        <option :value="m.id" x-text="`${m.name} (${m.sku})`"></option>
                                    </template>
                                </select>
                            </div>
                            <div>
                                <x-input-label for="qty" :value="__('Cantidad')" />
                                <input id="qty" type="number" min="1" x-model.number="qty" :max="selected ? selected.stock : 1" class="mt-1 block w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <p x-show="selected && qty > selected.stock" x-cloak class="mt-1 text-xs font-semibold text-rose-600" x-text="`Solo hay ${selected.stock} ${selected.stock === 1 ? 'unidad' : 'unidades'} en stock`"></p>
                            </div>
                            <button type="button" @click="addItem()" :disabled="!selected" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 disabled:cursor-not-allowed disabled:opacity-40">+ {{ __('Agregar') }}</button>
                        </div>
                        <div x-show="view === 'existing' && selected" x-cloak class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1 rounded-md bg-slate-50 px-3 py-2 text-sm text-slate-700">
                            <span class="font-mono text-xs text-slate-500" x-text="selected.sku"></span>
                            <span><strong class="text-indigo-600" x-text="`Bs ${Number(selected.price).toFixed(2)} ($${(Number(selected.price) / 6.96).toFixed(2)})`"></strong></span>
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-800" x-show="selected.stock > 0">
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 12H4M12 4v16"/></svg>
                                <span x-text="`Máx: ${selected.stock} ${selected.stock === 1 ? 'unidad' : 'unidades'} en stock`"></span>
                            </span>
                            <span class="inline-flex items-center rounded-full bg-rose-100 px-2.5 py-0.5 text-xs font-semibold text-rose-700" x-show="selected.stock === 0">Sin stock disponible</span>
                        </div>

                        {{-- Producto nuevo (solo administradores) --}}
                        @if (auth()->user()->isAdmin())
                            <div x-show="view === 'new'" class="mt-4 grid gap-3 sm:grid-cols-6 sm:items-end">
                                <div class="sm:col-span-2">
                                    <x-input-label for="new_name" :value="__('Nombre del producto')" />
                                    <input id="new_name" type="text" x-model="newForm.name" placeholder="{{ __('Ej.: Vitamina E 400 UI') }}" class="mt-1 block w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                <div>
                                    <x-input-label for="new_price" :value="__('Precio')" />
                                    <input id="new_price" type="number" min="0.01" step="0.01" x-model.number="newForm.price" placeholder="0.00" class="mt-1 block w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                <div>
                                    <x-input-label for="new_qty" :value="__('Cantidad')" />
                                    <input id="new_qty" type="number" min="1" x-model.number="newForm.quantity" class="mt-1 block w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                <div>
                                    <x-input-label for="new_category" :value="__('Categoría')" />
                                    <select id="new_category" x-model="newForm.category_id" class="mt-1 block w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="">{{ __('Sin categoría') }}</option>
                                        <template x-for="c in window.__categories" :key="c.id">
                                            <option :value="c.id" x-text="c.name"></option>
                                        </template>
                                    </select>
                                </div>
                                <button type="button" @click="addNewItem()" :disabled="!newForm.name.trim() || Number(newForm.price) <= 0" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 disabled:cursor-not-allowed disabled:opacity-40">+ {{ __('Agregar') }}</button>
                            </div>
                            <div x-show="view === 'new'" class="mt-3 grid gap-3 sm:grid-cols-2">
                                <div>
                                    <x-input-label for="new_sku" :value="__('SKU (opcional)')" />
                                    <input id="new_sku" type="text" x-model="newForm.sku" placeholder="{{ __('Se genera automáticamente si se deja vacío') }}" class="mt-1 block w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                <div>
                                    <x-input-label for="new_expiration" :value="__('Caducidad (opcional)')" />
                                    <input id="new_expiration" type="date" x-model="newForm.expiration_date" class="mt-1 block w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                            </div>
                            <p class="mt-3 text-xs text-slate-500">{{ __('El producto se crea en el catálogo y en el inventario (con su lote inicial) al registrar la venta. Solo administradores pueden crear productos desde el punto de venta.') }}</p>
                        @else
                            <p class="mt-4 text-sm text-slate-600">{{ __('Solo puedes vender productos ya registrados en el catálogo.') }}</p>
                        @endif

                        <p class="mt-3 text-xs text-slate-500">{{ __('El punto de venta valida el stock disponible y descuenta automáticamente del inventario (política FEFO).') }}</p>
                    </section>

                    <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                        <div class="border-b border-slate-100 px-6 py-4"><h3 class="font-semibold text-slate-900">{{ __('Productos en la venta') }}</h3></div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-slate-100 text-sm">
                                <thead class="bg-slate-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Producto') }}</th>
                                        <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Precio') }}</th>
                                        <th class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Cant.') }}</th>
                                        <th class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Máx. stock') }}</th>
                                        <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Subtotal') }}</th>
                                        <th class="px-4 py-3"></th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    <template x-for="(item, index) in items" :key="(item.is_new ? 'n' : 'e') + index">
                                        <tr>
                                            <td class="px-4 py-3 font-medium text-slate-900">
                                                <span x-text="item.name"></span>
                                                <template x-if="item.is_new">
                                                    <span class="ml-2 rounded-full bg-indigo-100 px-2 py-0.5 text-xs font-semibold text-indigo-700">{{ __('nuevo') }}</span>
                                                </template>
                                            </td>
                                            <td class="px-4 py-3 text-right text-slate-700" x-text="`Bs ${item.price.toFixed(2)} ($${(item.price / 6.96).toFixed(2)})`"></td>
                                            <td class="px-4 py-3 text-center text-slate-700" x-text="item.quantity"></td>
                                            <td class="px-4 py-3 text-center">
                                                <template x-if="!item.is_new">
                                                    <span class="inline-block rounded-full bg-slate-100 px-2 py-0.5 text-xs font-semibold text-slate-600" x-text="item.stock"></span>
                                                </template>
                                                <template x-if="item.is_new">
                                                    <span class="text-xs text-slate-400">—</span>
                                                </template>
                                            </td>
                                            <td class="px-4 py-3 text-right font-semibold text-slate-900" x-text="`Bs ${(item.price * item.quantity).toFixed(2)} ($${((item.price * item.quantity) / 6.96).toFixed(2)})`"></td>
                                            <td class="px-4 py-3 text-right">
                                                <button type="button" @click="removeItem(index)" class="rounded-md px-2 py-1 text-xs font-semibold text-rose-600 hover:bg-rose-50">{{ __('Quitar') }}</button>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                        <div x-show="items.length === 0" x-cloak class="px-6 py-10 text-center text-sm text-slate-500">{{ __('Aún no has añadido productos a la venta.') }}</div>
                    </section>
                </div>

                <div class="space-y-6 lg:col-span-2">
                    <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                        <h3 class="font-semibold text-slate-900">{{ __('Cliente y pago') }}</h3>
                        <div class="mt-4 space-y-4">
                            <div>
                                <x-input-label for="customer_id" :value="__('Cliente')" />
                                <select id="customer_id" name="customer_id" class="mt-1 block w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="">{{ __('Cliente mostrador (sin registro)') }}</option>
                                    @foreach ($customers as $customer)
                                        <option value="{{ $customer->id }}" @selected(old('customer_id') == $customer->id)>{{ $customer->nombre }}{{ $customer->documento ? ' · '.$customer->documento : '' }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <x-input-label for="payment_method" :value="__('Método de pago')" />
                                <select id="payment_method" name="payment_method" class="mt-1 block w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    @foreach (config('site.sales.payment_methods') as $method)
                                        <option value="{{ $method }}" @selected(old('payment_method') === $method || $method === 'cash')>{{ \App\Helpers\SaleHelper::paymentLabel($method) }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </section>

                    <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                        <h3 class="font-semibold text-slate-900">{{ __('Resumen') }}</h3>
                        <dl class="mt-4 space-y-2 text-sm">
                            <div class="flex items-center justify-between"><dt class="text-slate-500">{{ __('Subtotal') }}</dt><dd class="font-medium text-slate-800" x-text="`Bs ${subtotal.toFixed(2)} ($${(subtotal / 6.96).toFixed(2)})`"></dd></div>
                            <div class="flex items-center justify-between"><dt class="text-slate-500">{{ __('Impuestos') }}</dt><dd class="font-medium text-slate-800" x-text="`Bs ${taxAmount.toFixed(2)} ($${(taxAmount / 6.96).toFixed(2)})`"></dd></div>
                            <div class="flex items-center justify-between border-t border-slate-100 pt-3 text-base"><dt class="font-semibold text-slate-900">{{ __('Total') }}</dt><dd class="font-bold text-indigo-600" x-text="`Bs ${total.toFixed(2)} ($${(total / 6.96).toFixed(2)})`"></dd></div>
                        </dl>

                        <template x-for="(item, index) in items" :key="(item.is_new ? 'np' : 'p') + index">
                            <div class="hidden">
                                <template x-if="item.is_new">
                                    <div>
                                        <input type="hidden" :name="`new_products[${index}][name]`" :value="item.name">
                                        <input type="hidden" :name="`new_products[${index}][price]`" :value="item.price">
                                        <input type="hidden" :name="`new_products[${index}][quantity]`" :value="item.quantity">
                                        <input type="hidden" :name="`new_products[${index}][sku]`" :value="item.sku || ''">
                                        <input type="hidden" :name="`new_products[${index}][category_id]`" :value="item.category_id || ''">
                                        <input type="hidden" :name="`new_products[${index}][expiration_date]`" :value="item.expiration_date || ''">
                                    </div>
                                </template>
                                <template x-if="!item.is_new">
                                    <div>
                                        <input type="hidden" :name="`items[${index}][medicine_id]`" :value="item.medicine_id">
                                        <input type="hidden" :name="`items[${index}][quantity]`" :value="item.quantity">
                                    </div>
                                </template>
                            </div>
                        </template>

                        <button type="submit" :disabled="items.length === 0" class="mt-6 inline-flex w-full items-center justify-center rounded-md bg-slate-800 px-4 py-3 text-sm font-semibold text-white shadow-sm hover:bg-slate-700 disabled:cursor-not-allowed disabled:opacity-40">
                            {{ __('Registrar venta') }}
                        </button>
                    </section>
                </div>
            </form>
        </div>
    </div>

    <style>[x-cloak] { display: none !important; }</style>
</x-app-layout>