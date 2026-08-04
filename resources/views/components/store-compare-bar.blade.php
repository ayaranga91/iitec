@if (($compareSummary['hasItems'] ?? false) && ($compareSummary['count'] ?? 0) > 0)
    <div class="fixed inset-x-0 bottom-4 z-[70] px-4">
        <div class="container-shell">
            <div class="mx-auto flex max-w-4xl flex-col gap-4 rounded-[1.75rem] border border-slate-200 bg-white/95 px-5 py-4 shadow-2xl backdrop-blur md:flex-row md:items-center md:justify-between">
                <div class="min-w-0">
                    <p class="text-xs font-black uppercase tracking-[0.24em] text-sky-600">Comparador activo</p>
                    <p class="mt-1 text-sm font-semibold text-slate-900">
                        {{ $compareSummary['count'] }} de {{ $compareSummary['maxItems'] }} productos seleccionados
                    </p>
                    <p class="mt-1 truncate text-sm text-slate-500">
                        {{ collect($compareSummary['names'] ?? [])->implode(' · ') }}
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ route('compare.index') }}" class="iitec-btn-primary whitespace-nowrap">Ver comparacion</a>
                    <form action="{{ route('compare.clear') }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-secondary whitespace-nowrap">Limpiar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endif
