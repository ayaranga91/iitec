<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ $title ?? 'Panel administrador' }} | {{ config('app.name') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @stack('head')
    </head>
    <body class="bg-slate-100 text-slate-900">
        <div class="min-h-screen lg:grid lg:grid-cols-[18rem_1fr]">
            <aside class="border-b border-slate-200 bg-white lg:min-h-screen lg:border-b-0 lg:border-r">
                <div class="p-6">
                    <a href="{{ route('dashboard') }}" class="text-xl font-black uppercase tracking-[0.24em] text-slate-950">IITEC</a>
                    <p class="mt-2 text-xs uppercase tracking-[0.28em] text-slate-400">Admin panel</p>
                </div>
                <div class="px-4 pb-6">
                    @include('admin.partials.navigation')
                </div>
            </aside>

            <div>
                <header class="border-b border-slate-200 bg-white/90 backdrop-blur">
                    <div class="panel-shell flex items-center justify-between py-5">
                        <div>
                            <p class="section-kicker">Administracion</p>
                            @isset($header)
                                {{ $header }}
                            @else
                                <h1 class="mt-2 text-2xl font-black text-slate-950">Panel administrador</h1>
                            @endisset
                        </div>
                        <div class="flex items-center gap-3 text-sm text-slate-500">
                            <a href="{{ route('home') }}" class="hover:text-orange-600">Ver tienda</a>
                            <a href="{{ route('customer.dashboard') }}" class="hover:text-orange-600">Mi cuenta</a>
                        </div>
                    </div>
                </header>

                <main class="py-10">
                    <div class="panel-shell mb-6 space-y-3">
                        @if (session('success'))
                            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-800">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="rounded-2xl border border-rose-200 bg-rose-50 px-5 py-4 text-sm font-medium text-rose-800">
                                {{ session('error') }}
                            </div>
                        @endif
                    </div>

                    {{ $slot ?? '' }}
                    @yield('content')
                </main>
            </div>
        </div>
    </body>
</html>
