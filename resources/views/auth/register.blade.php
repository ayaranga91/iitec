<x-guest-layout>
    @include('auth.partials.register-form', ['modalMode' => false, 'googleConfigured' => filled(config('services.google.client_id')) && filled(config('services.google.client_secret')) && filled(config('services.google.redirect'))])
</x-guest-layout>
