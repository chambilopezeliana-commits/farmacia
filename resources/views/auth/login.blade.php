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
    <div class="quick-users">
        <p>Cambiar de usuario · acceso rápido</p>
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <input type="hidden" name="email" value="elu@gmail.com">
            <input type="hidden" name="password" value="elu123">
            <button type="submit"><b>Entrar como Administrador</b><small>elu@gmail.com · acceso total</small></button>
        </form>
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <input type="hidden" name="email" value="edu@gmail.com">
            <input type="hidden" name="password" value="edu123">
            <button type="submit"><b>Entrar como Vendedor</b><small>edu@gmail.com · panel y ventas</small></button>
        </form>
    </div>
    <a class="login-back" href="{{ url('/') }}">&larr; Volver a la portada</a>
</x-guest-layout>
