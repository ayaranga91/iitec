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
                            <div x-data="{ open: false }" class="relative">
                                <button type="button" @click="open = !open" class="relative inline-flex h-11 w-11 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-600 transition hover:border-orange-200 hover:text-orange-600">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path d="M15 17h5l-1.4-1.4A2 2 0 0 1 18 14.2V11a6 6 0 1 0-12 0v3.2a2 2 0 0 1-.6 1.4L4 17h5" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M10 17a2 2 0 1 0 4 0" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    @if (($adminNotificationsUnreadCount ?? 0) > 0)
                                        <span class="absolute -right-1 -top-1 inline-flex min-h-5 min-w-5 items-center justify-center rounded-full bg-orange-500 px-1.5 text-[11px] font-bold text-white">
                                            {{ $adminNotificationsUnreadCount > 99 ? '99+' : $adminNotificationsUnreadCount }}
                                        </span>
                                    @endif
                                </button>

                                <div
                                    x-cloak
                                    x-show="open"
                                    @click.outside="open = false"
                                    @keydown.escape.window="open = false"
                                    x-transition
                                    class="absolute right-0 top-14 z-50 w-[24rem] rounded-3xl border border-slate-200 bg-white p-4 shadow-xl"
                                >
                                    <div class="flex items-center justify-between gap-3 border-b border-slate-200 pb-3">
                                        <div>
                                            <p class="text-sm font-black text-slate-950">Notificaciones</p>
                                            <p class="text-xs text-slate-500">{{ $adminNotificationsUnreadCount ?? 0 }} sin leer</p>
                                        </div>
                                        <a href="{{ route('admin.notifications.index') }}" class="text-xs font-semibold text-orange-600 transition hover:text-orange-700">Ver todas</a>
                                    </div>

                                    <div class="mt-3 max-h-[24rem] space-y-3 overflow-y-auto pr-1">
                                        @forelse ($adminNotifications ?? [] as $notification)
                                            <div class="rounded-2xl border border-slate-200 p-3 {{ $notification->is_read ? 'bg-slate-50/70' : 'bg-white' }}">
                                                <div class="flex items-start justify-between gap-3">
                                                    <div class="min-w-0">
                                                        <div class="flex flex-wrap items-center gap-2">
                                                            <x-admin-notification-badge :severity="$notification->severity" />
                                                            <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-slate-400">{{ $notification->created_at->format('d/m H:i') }}</p>
                                                        </div>
                                                        <p class="mt-2 text-sm font-bold text-slate-900">{{ $notification->title }}</p>
                                                        <p class="mt-1 text-sm leading-6 text-slate-600">{{ $notification->message }}</p>
                                                        @if ($notification->url)
                                                            <a href="{{ $notification->url }}" class="mt-2 inline-flex text-xs font-semibold text-orange-600 transition hover:text-orange-700">Abrir modulo</a>
                                                        @endif
                                                    </div>
                                                    @if (! $notification->is_read)
                                                        <form action="{{ route('admin.notifications.read', $notification) }}" method="POST">
                                                            @csrf
                                                            @method('PATCH')
                                                            <button type="submit" class="rounded-full border border-slate-200 px-2 py-1 text-[11px] font-semibold text-slate-600 transition hover:border-orange-200 hover:text-orange-600">Leer</button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </div>
                                        @empty
                                            <p class="py-8 text-center text-sm text-slate-500">No hay alertas por ahora.</p>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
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
