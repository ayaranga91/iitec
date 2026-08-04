<x-app-layout>
    <x-slot name="header">
        <div class="mt-2 flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black text-slate-950">Notificaciones</h1>
                <p class="mt-2 text-sm text-slate-500">Centro interno de alertas operativas del panel administrador.</p>
            </div>
            <form action="{{ route('admin.notifications.read-all') }}" method="POST">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn-secondary">Marcar todas como leidas</button>
            </form>
        </div>
    </x-slot>

    <div class="panel-shell space-y-6">
        <div class="space-y-4">
            @forelse ($notifications as $notification)
                <div class="card-panel p-6 {{ $notification->is_read ? 'opacity-80' : 'border-l-4 border-l-orange-500' }}">
                    <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                        <div class="space-y-3">
                            <div class="flex flex-wrap items-center gap-3">
                                <x-admin-notification-badge :severity="$notification->severity" />
                                @if (! $notification->is_read)
                                    <span class="inline-flex h-2.5 w-2.5 rounded-full bg-orange-500"></span>
                                @endif
                                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-400">{{ $notification->created_at->format('d/m/Y H:i') }}</p>
                            </div>
                            <div>
                                <h2 class="text-lg font-black text-slate-950">{{ $notification->title }}</h2>
                                <p class="mt-2 text-sm leading-7 text-slate-600">{{ $notification->message }}</p>
                            </div>
                            @if ($notification->url)
                                <a href="{{ $notification->url }}" class="inline-flex items-center text-sm font-semibold text-orange-600 transition hover:text-orange-700">Ir al modulo</a>
                            @endif
                        </div>
                        <div class="flex flex-wrap gap-3">
                            @if (! $notification->is_read)
                                <form action="{{ route('admin.notifications.read', $notification) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn-secondary">Marcar leida</button>
                                </form>
                            @endif
                            <form action="{{ route('admin.notifications.destroy', $notification) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center rounded-full bg-rose-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-rose-700">Eliminar</button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="card-panel p-10 text-center text-slate-500">
                    No hay notificaciones registradas.
                </div>
            @endforelse
        </div>

        <div>{{ $notifications->links() }}</div>
    </div>
</x-app-layout>
