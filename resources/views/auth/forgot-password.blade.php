<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />
    @include('auth.partials.forgot-password-form', ['modalMode' => false])
</x-guest-layout>
