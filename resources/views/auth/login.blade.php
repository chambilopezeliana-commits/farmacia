<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <h2>Inicia tu jornada</h2>
    <p class="lead">Accede al panel de Farmacia Vital y mantén todo bajo control.</p>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="field">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" type="text" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="Tu usuario" />
            <x-input-error :messages="$errors->get('email')" class="field-error" />
        </div>

        <div class="field">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password"
                            type="password"
                            name="password"
                            required autocomplete="current-password" placeholder="Tu contraseña" />
            <x-input-error :messages="$errors->get('password')" class="field-error" />
        </div>

        <div class="remember">
            <label for="remember_me">
                <input id="remember_me" type="checkbox" name="remember">
                <span>{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="submit-row">
            @if (Route::has('password.request'))
                <a class="forgot" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <button class="submit" type="submit">
                {{ __('Log in') }}
                <span aria-hidden="true">&rarr;</span>
            </button>
        </div>
    </form>
    <a class="login-back" href="{{ url('/') }}">&larr; Volver a la portada</a>
</x-guest-layout>
