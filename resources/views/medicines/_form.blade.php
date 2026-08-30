<div class="grid gap-5 sm:grid-cols-2">
    <div class="sm:col-span-2"><x-input-label for="name" :value="__('Nombre')" /><x-text-input id="name" name="name" class="mt-1 block w-full" :value="old('name', $medicine?->name)" required /><x-input-error :messages="$errors->get('name')" class="mt-2" /></div>
    <div><x-input-label for="sku" :value="__('SKU')" /><x-text-input id="sku" name="sku" class="mt-1 block w-full" :value="old('sku', $medicine?->sku)" required /><x-input-error :messages="$errors->get('sku')" class="mt-2" /></div>
    <div><x-input-label for="category_id" :value="__('Categoría')" /><select id="category_id" name="category_id" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required><option value="">{{ __('Selecciona una categoría') }}</option>@foreach ($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id', $medicine?->category_id) == $category->id)>{{ $category->name }}</option>@endforeach</select><x-input-error :messages="$errors->get('category_id')" class="mt-2" /></div>
    <div><x-input-label for="price" :value="__('Precio (Bs)')" /><x-text-input id="price" name="price" type="number" step="0.01" min="0" class="mt-1 block w-full" :value="old('price', $medicine?->price)" required /><x-input-error :messages="$errors->get('price')" class="mt-2" /></div>
    <div><x-input-label for="stock" :value="$medicine ? __('Stock actual') : __('Stock inicial')" /><x-text-input id="stock" name="stock" type="number" min="0" class="mt-1 block w-full" :value="old('stock', $medicine?->stock ?? 0)" :disabled="$medicine ? true : false" :required="$medicine ? false : true" /><x-input-error :messages="$errors->get('stock')" class="mt-2" /></div>
    <div><x-input-label for="minimum_stock" :value="__('Stock mínimo')" /><x-text-input id="minimum_stock" name="minimum_stock" type="number" min="0" class="mt-1 block w-full" :value="old('minimum_stock', $medicine?->minimum_stock ?? 0)" required /></div>
    <div><x-input-label for="expiration_date" :value="__('Fecha de caducidad')" /><x-text-input id="expiration_date" name="expiration_date" type="date" class="mt-1 block w-full" :value="old('expiration_date', $medicine?->expiration_date?->format('Y-m-d'))" :disabled="$medicine ? true : false" /><x-input-error :messages="$errors->get('expiration_date')" class="mt-2" /></div>
    @if ($medicine)
        <div class="sm:col-span-2 rounded-md border border-indigo-100 bg-indigo-50 px-4 py-3 text-xs text-indigo-800">{{ __('El stock y la fecha de caducidad se gestionan con los movimientos de inventario (entradas y salidas por lote).') }}</div>
    @endif
    <div class="sm:col-span-2">
        <x-input-label for="image" :value="__('Imagen del medicamento')" />
        <input id="image" name="image" type="file" accept="image/*" class="mt-1 block w-full text-sm text-slate-600 file:mr-4 file:rounded-md file:border-0 file:bg-indigo-600 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-indigo-500" />
        @if ($medicine?->image_url)
            <div class="mt-3 overflow-hidden rounded-lg border border-slate-200 bg-slate-50 p-2">
                <img src="{{ $medicine->image_url }}" alt="{{ $medicine->name }}" class="h-24 w-24 rounded-md object-cover" />
            </div>
        @endif
        <p class="mt-1 text-xs text-slate-500">{{ __('Sube una imagen propia del medicamento o usa una URL si prefieres.') }}</p>
        <x-input-error :messages="$errors->get('image')" class="mt-2" />
    </div>
    <div class="sm:col-span-2"><x-input-label for="image_url" :value="__('URL de imagen alternativa')" /><x-text-input id="image_url" name="image_url" type="url" class="mt-1 block w-full" placeholder="https://example.com/imagen.jpg" :value="old('image_url', $medicine?->image_url)" /><p class="mt-1 text-xs text-slate-500">{{ __('Opcional si quieres usar una foto externa en lugar de subir una imagen desde tu equipo.') }}</p><x-input-error :messages="$errors->get('image_url')" class="mt-2" /></div>
    <div class="sm:col-span-2"><x-input-label for="description" :value="__('Descripción')" /><textarea id="description" name="description" rows="3" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $medicine?->description) }}</textarea></div>
    <label class="inline-flex items-center gap-2"><input type="checkbox" name="requires_prescription" value="1" @checked(old('requires_prescription', $medicine?->requires_prescription)) class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"><span class="text-sm text-slate-700">{{ __('Requiere receta') }}</span></label>
    <label class="inline-flex items-center gap-2"><input type="checkbox" name="active" value="1" @checked(old('active', $medicine?->active ?? true)) class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"><span class="text-sm text-slate-700">{{ __('Medicamento activo') }}</span></label>
</div>
<div class="mt-6 flex justify-end gap-3"><a href="{{ route('medicamentos.index') }}" class="rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">{{ __('Cancelar') }}</a><x-primary-button>{{ __('Guardar medicamento') }}</x-primary-button></div>
