<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <h2>Inicia tu jornada</h2>
    <p class="lead">Accede al panel de Farmacia Vital y mantén todo bajo control.</p>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="field">
            <x-input-label for="email" :value="__('Correo electrónico')" />
            <x-text-input id="email" type="text" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="Tu correo" />
            <x-input-error :messages="$errors->get('email')" class="field-error" />
        </div>

        <div class="field">
            <x-input-label for="password" :value="__('Contraseña')" />
            <x-text-input id="password"
                            type="password"
                            name="password"
                            required autocomplete="current-password" placeholder="Tu contraseña" />
            <x-input-error :messages="$errors->get('password')" class="field-error" />
        </div>

        <div class="remember">
            <label for="remember_me">
                <input id="remember_me" type="checkbox" name="remember">
                <span>{{ __('Recordarme') }}</span>
            </label>
        </div>

        <div class="submit-row">
            @if (Route::has('password.request'))
                <a class="forgot" href="{{ route('password.request') }}">
                    {{ __('¿Olvidaste tu contraseña?') }}
                </a>
            @endif

            <button class="submit" type="submit">
                {{ __('Iniciar sesión') }}
                <span aria-hidden="true">&rarr;</span>
            </button>
        </div>
    </form>
    @php($quickUsers = \App\Models\User::query()->where('quick_login', true)->orderBy('name')->get())
    @if ($quickUsers->count() > 0)
        <div class="quick-users">
            <p>Cambiar de usuario · acceso rápido</p>
            @foreach ($quickUsers as $u)
                <button type="button" onclick="document.getElementById('email').value='{{ $u->email }}'; document.getElementById('password').focus();">
                    <b>{{ $u->roleLabel() }}</b><small>{{ $u->email }} · rellena tu contraseña</small>
                </button>
            @endforeach
        </div>
    @endif
    <a class="login-back" href="{{ url('/') }}">&larr; Volver a la portada</a>
</x-guest-layout>
