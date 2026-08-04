<x-app-layout>
    <x-slot name="header">
        <div class="mt-2 flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black text-slate-950">Opiniones</h1>
                <p class="mt-2 text-sm text-slate-500">Modera calificaciones, valida compras verificadas y controla la reputacion publica del catalogo.</p>
            </div>
        </div>
    </x-slot>

    <div class="panel-shell space-y-6">
        <div class="card-panel p-6">
            <form method="GET" class="grid gap-4 md:grid-cols-4">
                <input type="search" name="product" value="{{ $filters['product'] ?? '' }}" placeholder="Buscar producto" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                <select name="status" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    <option value="">Todos los estados</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
                <select name="rating" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    <option value="">Todas las calificaciones</option>
                    @foreach ([5, 4, 3, 2, 1] as $rating)
                        <option value="{{ $rating }}" @selected((string) ($filters['rating'] ?? '') === (string) $rating)>{{ $rating }} estrella{{ $rating > 1 ? 's' : '' }}</option>
                    @endforeach
                </select>
                <div class="flex gap-3">
                    <button class="btn-primary" type="submit">Filtrar</button>
                    <a href="{{ route('admin.product-reviews.index') }}" class="btn-secondary">Limpiar</a>
                </div>
            </form>
        </div>

        @if ($reviews->count())
            <div class="space-y-4">
                @foreach ($reviews as $review)
                    <div class="card-panel p-6">
                        <div class="flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between">
                            <div class="space-y-3">
                                <div class="flex flex-wrap items-center gap-3">
                                    <h3 class="text-lg font-black text-slate-950">{{ $review->title }}</h3>
                                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold uppercase tracking-[0.2em] text-slate-600">{{ ucfirst($review->status) }}</span>
                                    @if ($review->is_verified_purchase)
                                        <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold uppercase tracking-[0.2em] text-emerald-700">Compra verificada</span>
                                    @endif
                                </div>
                                <p class="text-sm font-semibold text-slate-700">{{ $review->product?->name ?: 'Producto eliminado' }}</p>
                                <p class="text-sm text-slate-500">Cliente: {{ $review->user?->name ?: 'Invitado' }}</p>
                                <div class="flex items-center gap-1 text-amber-400">
                                    @for ($star = 1; $star <= 5; $star++)
                                        <svg class="h-4 w-4 {{ $star <= $review->rating ? 'fill-current' : 'fill-slate-200 text-slate-200' }}" viewBox="0 0 20 20" aria-hidden="true">
                                            <path d="m10 1.75 2.238 4.535 5.005.727-3.622 3.53.855 4.984L10 13.173 5.524 15.526l.855-4.984-3.622-3.53 5.005-.727L10 1.75Z"/>
                                        </svg>
                                    @endfor
                                </div>
                                <p class="text-sm leading-7 text-slate-600">{{ $review->comment }}</p>
                                @if ($review->admin_note)
                                    <div class="rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                                        Nota admin: {{ $review->admin_note }}
                                    </div>
                                @endif
                            </div>

                            <div class="w-full max-w-sm space-y-3">
                                <form action="{{ route('admin.product-reviews.update', $review) }}" method="POST" class="space-y-3">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                                        <option value="approved" @selected($review->status === 'approved')>Aprobar</option>
                                        <option value="rejected" @selected($review->status === 'rejected')>Rechazar</option>
                                    </select>
                                    <textarea name="admin_note" rows="3" placeholder="Nota interna o motivo de rechazo" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">{{ old('admin_note', $review->admin_note) }}</textarea>
                                    <button type="submit" class="btn-primary w-full">Guardar moderacion</button>
                                </form>

                                <x-admin.delete-button :action="route('admin.product-reviews.destroy', $review)" message="Se eliminara la opinion {{ $review->title }} de forma permanente." />
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div>{{ $reviews->links() }}</div>
        @else
            <x-admin.partials.empty-state title="Sin opiniones" description="Todavia no hay reseñas registradas para moderar." />
        @endif
    </div>
</x-app-layout>
