@props([
    'action',
    'message' => 'Esta accion no se puede deshacer.',
])

<div x-data="{ open: false }" class="inline-flex">
    <button type="button" @click="open = true" class="inline-flex items-center rounded-xl border border-rose-200 px-3 py-2 text-sm font-semibold text-rose-700 transition hover:bg-rose-50">
        Eliminar
    </button>

    <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/50 p-4">
        <div @click.outside="open = false" class="w-full max-w-md rounded-3xl bg-white p-6 shadow-2xl">
            <p class="section-kicker">Confirmacion</p>
            <h3 class="mt-2 text-2xl font-black text-slate-950">Eliminar registro</h3>
            <p class="mt-4 text-sm leading-7 text-slate-600">{{ $message }}</p>

            <div class="mt-6 flex items-center justify-end gap-3">
                <button type="button" @click="open = false" class="btn-secondary">Cancelar</button>
                <form action="{{ $action }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center rounded-full bg-rose-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-rose-700">
                        Confirmar eliminacion
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
