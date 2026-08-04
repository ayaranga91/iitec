<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />
    @include('auth.partials.login-form', ['modalMode' => false, 'googleConfigured' => filled(config('services.google.client_id')) && filled(config('services.google.client_secret')) && filled(config('services.google.redirect'))])
</x-guest-layout>
