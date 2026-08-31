<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Foto de perfil') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __('Sube una foto para identificarte en el sistema.') }}
        </p>
    </header>

    <form method="post" action="{{ route('profile.avatar') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
        @csrf

        <div class="flex items-center gap-5">
            <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="h-20 w-20 rounded-full border-2 border-[#34d399]/50 object-cover">

            <div class="flex-1">
                <x-input-label for="avatar" :value="__('Imagen')" />
                <input id="avatar" name="avatar" type="file" accept="image/*"
                    class="mt-1 block w-full text-sm text-gray-700 file:mr-4 file:rounded-md file:border-0 file:bg-indigo-600 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-indigo-500" />
                <x-input-error class="mt-2" :messages="$errors->get('avatar')" />
                <p class="mt-1 text-xs text-slate-500">JPG, PNG o WebP · máximo 2MB</p>
            </div>
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Subir foto') }}</x-primary-button>

            @if (session('status') === 'avatar-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600"
                >{{ __('Foto actualizada.') }}</p>
            @endif
        </div>
    </form>
</section>
