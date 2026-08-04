@props([
    'products',
    'activeFilterChips' => [],
    'filters' => [],
    'sortOptions' => [],
    'filterButtonLabel' => 'Filtros',
])

<div class="flex flex-col gap-4">
    <div class="flex flex-col gap-4 rounded-[1.75rem] border border-slate-200 bg-white p-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="space-y-1">
            <p class="text-sm font-semibold text-slate-500">{{ $products->total() }} resultados</p>
            <p class="text-xs text-slate-400">Usa filtros por categoria, marca, etiquetas, stock, ofertas y atributos tecnicos.</p>
        </div>

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
            <button type="button" @click="filtersOpen = true" class="btn-secondary lg:hidden">
                Filtrar
            </button>

            <form action="{{ url()->current() }}" method="GET" class="flex items-center gap-3">
                @foreach (request()->except(['sort', 'page']) as $key => $value)
                    @if (is_array($value))
                        @foreach ($value as $nestedKey => $nestedValue)
                            @if (is_array($nestedValue))
                                @foreach ($nestedValue as $childValue)
                                    <input type="hidden" name="{{ $key }}[{{ $nestedKey }}][]" value="{{ $childValue }}">
                                @endforeach
                            @else
                                <input type="hidden" name="{{ $key }}[]" value="{{ $nestedValue }}">
                            @endif
                        @endforeach
                    @else
                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                    @endif
                @endforeach

                <label for="catalog-sort" class="text-sm font-semibold text-slate-600">Ordenar</label>
                <select id="catalog-sort" name="sort" class="store-select min-w-[12rem]" onchange="this.form.submit()">
                    @foreach ($sortOptions as $option)
                        <option value="{{ $option['value'] }}" @selected(($filters['sort'] ?? 'recent') === $option['value'])>{{ $option['label'] }}</option>
                    @endforeach
                </select>
            </form>
        </div>
    </div>

    @if ($activeFilterChips)
        <div class="flex flex-wrap gap-2">
            @foreach ($activeFilterChips as $chip)
                <span class="inline-flex items-center rounded-full border border-sky-100 bg-sky-50 px-3 py-1.5 text-xs font-semibold text-sky-700">
                    {{ $chip }}
                </span>
            @endforeach
        </div>
    @endif
</div>
