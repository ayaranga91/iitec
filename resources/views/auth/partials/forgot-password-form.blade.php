@props([
    'modalMode' => false,
])

<form method="POST" action="{{ route('password.email') }}" class="space-y-4">
    @csrf
    @if ($modalMode)
        <input type="hidden" name="auth_modal" value="1">
        <input type="hidden" name="auth_tab" value="forgot">
    @endif

    <div>
        <label for="{{ $modalMode ? 'modal_forgot_email' : 'email' }}" class="mb-2 block text-sm font-semibold text-slate-700">Correo</label>
        <input id="{{ $modalMode ? 'modal_forgot_email' : 'email' }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm" type="email" name="email" value="{{ old('email') }}" required autofocus>
        @error('email')
            <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <p class="text-sm leading-7 text-slate-600">Te enviaremos un enlace para restablecer tu contraseña al correo registrado.</p>

    <button type="submit" class="inline-flex w-full items-center justify-center rounded-full bg-sky-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-sky-700">
        Enviar enlace de recuperacion
    </button>
</form>
