@props([
    'modalMode' => false,
    'googleConfigured' => false,
])

<form method="POST" action="{{ route('register') }}" class="space-y-4">
    @csrf
    @if ($modalMode)
        <input type="hidden" name="auth_modal" value="1">
        <input type="hidden" name="auth_tab" value="register">
    @endif
    <input type="hidden" name="intended" value="{{ old('intended', url()->full()) }}">

    <div>
        <label for="{{ $modalMode ? 'modal_register_name' : 'name' }}" class="mb-2 block text-sm font-semibold text-slate-700">Nombres</label>
        <input id="{{ $modalMode ? 'modal_register_name' : 'name' }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
        @error('name')
            <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="{{ $modalMode ? 'modal_register_email' : 'email' }}" class="mb-2 block text-sm font-semibold text-slate-700">Correo</label>
        <input id="{{ $modalMode ? 'modal_register_email' : 'email' }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm" type="email" name="email" value="{{ old('email') }}" required autocomplete="username">
        @error('email')
            <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="{{ $modalMode ? 'modal_register_phone' : 'phone' }}" class="mb-2 block text-sm font-semibold text-slate-700">Telefono opcional</label>
        <input id="{{ $modalMode ? 'modal_register_phone' : 'phone' }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm" type="text" name="phone" value="{{ old('phone') }}" autocomplete="tel">
        @error('phone')
            <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="{{ $modalMode ? 'modal_register_password' : 'password' }}" class="mb-2 block text-sm font-semibold text-slate-700">Contraseña</label>
        <input id="{{ $modalMode ? 'modal_register_password' : 'password' }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm" type="password" name="password" required autocomplete="new-password">
        @error('password')
            <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="{{ $modalMode ? 'modal_register_password_confirmation' : 'password_confirmation' }}" class="mb-2 block text-sm font-semibold text-slate-700">Confirmar contraseña</label>
        <input id="{{ $modalMode ? 'modal_register_password_confirmation' : 'password_confirmation' }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm" type="password" name="password_confirmation" required autocomplete="new-password">
    </div>

    <label class="flex items-start gap-3 rounded-2xl border border-slate-200 px-4 py-3 text-sm text-slate-600">
        <input type="checkbox" name="terms" value="1" class="mt-0.5 rounded border-slate-300 text-sky-600" @checked(old('terms')) required>
        <span>Acepto los terminos y condiciones de uso de la tienda.</span>
    </label>
    @error('terms')
        <p class="text-sm text-rose-600">{{ $message }}</p>
    @enderror

    <button type="submit" class="inline-flex w-full items-center justify-center rounded-full bg-sky-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-sky-700">
        Crear cuenta
    </button>

    <div class="relative py-1">
        <div class="absolute inset-0 flex items-center">
            <div class="w-full border-t border-slate-200"></div>
        </div>
        <div class="relative flex justify-center">
            <span class="bg-white px-3 text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">o</span>
        </div>
    </div>

    <a href="{{ route('auth.google.redirect', ['intended' => url()->full()]) }}" class="inline-flex w-full items-center justify-center gap-3 rounded-full border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:border-slate-400 hover:bg-slate-50">
        <svg class="h-5 w-5" viewBox="0 0 24 24" aria-hidden="true">
            <path fill="#EA4335" d="M12 10.2v3.9h5.5c-.24 1.26-.96 2.32-2.04 3.03l3.3 2.56c1.92-1.77 3.04-4.38 3.04-7.48 0-.72-.07-1.42-.2-2.1H12Z"/>
            <path fill="#34A853" d="M12 21c2.76 0 5.08-.91 6.78-2.47l-3.3-2.56c-.91.61-2.08.97-3.48.97-2.67 0-4.94-1.8-5.74-4.22H2.84v2.65A10.23 10.23 0 0 0 12 21Z"/>
            <path fill="#4A90E2" d="M6.26 12.72A6.13 6.13 0 0 1 5.94 10c0-.95.16-1.87.45-2.72V4.63H2.84A10.23 10.23 0 0 0 1.8 10c0 1.65.4 3.22 1.04 4.72l3.42-2Z"/>
            <path fill="#FBBC05" d="M12 4.06c1.5 0 2.86.52 3.92 1.54l2.94-2.94C17.07.97 14.75 0 12 0 7.86 0 4.28 2.38 2.84 4.63l3.55 2.65C7.06 5.86 9.33 4.06 12 4.06Z"/>
        </svg>
        <span>Continuar con Google</span>
    </a>

    @if (! $googleConfigured)
        <p class="text-xs text-amber-600">Google Login aun no tiene credenciales configuradas. La estructura ya esta lista para activarlo.</p>
    @endif
</form>
