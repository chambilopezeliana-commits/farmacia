@php($isEdit = isset($user) && $user !== null)
<div class="grid gap-5">
    <div class="flex items-center gap-4">
        <img src="{{ $isEdit ? $user->avatar_url : 'https://ui-avatars.com/api/?name=&background=34d399&color=04121d&size=128' }}" alt="" class="h-20 w-20 rounded-full border-2 border-slate-200 object-cover">
        <div class="flex-1">
            <x-input-label for="avatar" :value="__('Foto de perfil')" />
            <input id="avatar" name="avatar" type="file" accept="image/*"
                class="mt-1 block w-full text-sm text-gray-700 file:mr-4 file:rounded-md file:border-0 file:bg-indigo-600 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-indigo-500" />
            <x-input-error :messages="$errors->get('avatar')" class="mt-2" />
            <p class="mt-1 text-xs text-slate-500">JPG, PNG o WebP · máximo 2MB {{ $isEdit ? '· déjalo vacío para mantener la actual' : '' }}</p>
        </div>
    </div>

    <div><x-input-label for="name" :value="__('Nombre completo *')" /><x-text-input id="name" name="name" class="mt-1 block w-full" :value="old('name', $isEdit ? $user->name : '')" required autofocus /><x-input-error :messages="$errors->get('name')" class="mt-2" /></div>

    <div><x-input-label for="email" :value="__('Correo electrónico *')" /><x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $isEdit ? $user->email : '')" required /><x-input-error :messages="$errors->get('email')" class="mt-2" /></div>

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <x-input-label for="password" :value="__($isEdit ? 'Contraseña (déjala vacía para no cambiarla)' : 'Contraseña *')" />
            <x-text-input id="password" name="password" type="password" class="mt-1 block w-full" autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>
        <div>
            <x-input-label for="password_confirmation" :value="__('Confirmar contraseña')" />
            <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full" autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>
    </div>

    <div>
        <x-input-label for="role" :value="__('Función *')" />
        <select id="role" name="role" class="mt-1 block w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            <option value="cashier" @selected(old('role', $isEdit ? $user->role : '') === 'cashier')>{{ __('Vendedor (acceso al punto de venta)') }}</option>
            <option value="admin" @selected(old('role', $isEdit ? $user->role : '') === 'admin')>{{ __('Administrador (acceso total)') }}</option>
        </select>
        <x-input-error :messages="$errors->get('role')" class="mt-2" />
    </div>

    <label class="inline-flex items-center gap-2">
        <input type="checkbox" name="quick_login" value="1" @checked(old('quick_login', $isEdit ? $user->quick_login : true)) class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
        <span class="text-sm text-slate-700">{{ __('Incluirlo en el acceso rápido del inicio de sesión') }}</span>
    </label>

    @if ($isEdit && $user->isAdmin())
        <p class="rounded-md bg-amber-50 px-3 py-2 text-xs text-amber-700">Este empleado es administrador y puede gestionar el sistema completo.</p>
    @endif
</div>
<div class="mt-6 flex justify-end gap-3">
    <a href="{{ route('usuarios.index') }}" class="rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">{{ __('Cancelar') }}</a>
    <x-primary-button>{{ $isEdit ? __('Guardar cambios') : __('Registrar empleado') }}</x-primary-button>
</div>
