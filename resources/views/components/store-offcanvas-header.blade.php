<div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
    <div>
        <p class="text-lg font-semibold text-slate-900">Hola 👋</p>
        <p class="mt-1 text-sm text-slate-500">Explora nuestras categorías</p>
    </div>

    <button
        type="button"
        class="inline-flex h-10 w-10 items-center justify-center rounded-full text-slate-500 transition hover:bg-slate-100 hover:text-slate-700"
        x-on:click="closeMenu()"
        aria-label="Cerrar menú de categorías"
    >
        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" aria-hidden="true">
            <path d="m5 5 10 10M15 5 5 15" stroke="currentColor" stroke-linecap="round" stroke-width="1.6"/>
        </svg>
    </button>
</div>
