<form action="{{ route('search.index') }}" method="GET" class="flex h-[4rem] w-full overflow-hidden rounded-[0.95rem] border border-slate-300 bg-white shadow-sm">
    <div class="flex items-center px-5 text-slate-400">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <circle cx="11" cy="11" r="6.25" stroke="currentColor" stroke-width="1.7"/>
            <path d="m16 16 3.75 3.75" stroke="currentColor" stroke-linecap="round" stroke-width="1.7"/>
        </svg>
    </div>
    <input
        type="search"
        name="q"
        value="{{ request('q') }}"
        placeholder="Buscar"
        class="min-w-0 flex-1 border-0 px-1 text-[1.05rem] text-slate-700 placeholder:text-slate-400 focus:ring-0"
    >
    <button type="submit" class="inline-flex min-w-[10.5rem] items-center justify-center bg-sky-600 px-6 text-[1.05rem] font-semibold text-white transition hover:bg-sky-700">
        Buscar
    </button>
</form>
