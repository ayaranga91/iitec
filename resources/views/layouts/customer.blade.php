<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ $seo['title'] ?? 'Mi cuenta' }} | {{ config('app.name') }}</title>
        <meta name="robots" content="noindex,nofollow">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @stack('head')
    </head>
    <body class="bg-stone-100 text-slate-900">
        <header class="border-b border-stone-200 bg-white">
            <div class="panel-shell flex items-center justify-between py-5">
                <a href="{{ route('home') }}" class="text-xl font-black uppercase tracking-[0.24em] text-slate-950">IITEC</a>
                <div class="flex items-center gap-4 text-sm text-slate-500">
                    <a href="{{ route('cart.index') }}" class="hover:text-orange-600">Carrito</a>
                    @if (auth()->user()?->canAccessAdminPanel())
                        <a href="{{ route('dashboard') }}" class="hover:text-orange-600">Admin</a>
                    @endif
                </div>
            </div>
        </header>

        <main class="panel-shell py-10">
            <div class="grid gap-8 lg:grid-cols-[18rem_1fr]">
                <aside class="card-panel p-4">
                    <div class="mb-4 px-3 pt-2">
                        <p class="section-kicker">Cliente</p>
                        <h2 class="mt-2 text-xl font-black text-slate-950">Mi cuenta</h2>
                    </div>
                    @include('customer.partials.navigation')
                </aside>

                <section>
                    <div class="mb-6 space-y-3">
                        @if (session('status'))
                            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-800">
                                {{ session('status') }}
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="rounded-2xl border border-rose-200 bg-rose-50 px-5 py-4 text-sm font-medium text-rose-800">
                                {{ session('error') }}
                            </div>
                        @endif
                    </div>

                    @yield('content')
                </section>
            </div>
        </main>
    </body>
</html>
