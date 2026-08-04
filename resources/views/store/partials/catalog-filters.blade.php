@props([
    'action',
    'filters' => [],
    'filterData' => [],
    'title' => 'Filtros',
    'submitLabel' => 'Aplicar filtros',
    'clearUrl' => null,
    'hidden' => [],
    'mobile' => false,
])

<div class="store-surface p-5 sm:p-6">
    <div class="flex items-center justify-between">
        <h2 class="text-lg font-black text-slate-950">{{ $title }}</h2>
        @if ($clearUrl)
            <a href="{{ $clearUrl }}" class="text-sm font-semibold text-sky-600 transition hover:text-sky-700">Limpiar</a>
        @endif
    </div>

    <form action="{{ $action }}" method="GET" class="mt-5 space-y-6">
        @foreach ($hidden as $name => $value)
            @if (is_array($value))
                @foreach ($value as $item)
                    <input type="hidden" name="{{ $name }}[]" value="{{ $item }}">
                @endforeach
            @elseif ($value !== null && $value !== '')
                <input type="hidden" name="{{ $name }}" value="{{ $value }}">
            @endif
        @endforeach

        <div class="space-y-3">
            <label for="{{ $mobile ? 'filter-category-mobile' : 'filter-category' }}" class="text-sm font-bold text-slate-900">Categoria</label>
            <select id="{{ $mobile ? 'filter-category-mobile' : 'filter-category' }}" name="category" class="store-select">
                <option value="">Todas</option>
                @foreach ($filterData['categories'] ?? [] as $category)
                    <option value="{{ $category['id'] }}" @selected((string) ($filters['category'] ?? '') === (string) $category['id'])>{{ $category['name'] }}</option>
                @endforeach
            </select>
        </div>

        <div class="space-y-3">
            <label for="{{ $mobile ? 'filter-brand-mobile' : 'filter-brand' }}" class="text-sm font-bold text-slate-900">Marca</label>
            <select id="{{ $mobile ? 'filter-brand-mobile' : 'filter-brand' }}" name="brand" class="store-select">
                <option value="">Todas</option>
                @foreach ($filterData['brands'] ?? [] as $brand)
                    <option value="{{ $brand['id'] }}" @selected((string) ($filters['brand'] ?? '') === (string) $brand['id'])>{{ $brand['name'] }}</option>
                @endforeach
            </select>
        </div>

        <div class="space-y-3">
            <p class="text-sm font-bold text-slate-900">Rango de precio</p>
            <div class="grid grid-cols-2 gap-3">
                <input type="number" step="0.01" min="0" name="price_min" value="{{ $filters['price_min'] ?? '' }}" placeholder="Min" class="store-input">
                <input type="number" step="0.01" min="0" name="price_max" value="{{ $filters['price_max'] ?? '' }}" placeholder="Max" class="store-input">
            </div>
        </div>

        @if (! empty($filterData['tags']))
            <div class="space-y-3">
                <p class="text-sm font-bold text-slate-900">Etiquetas comerciales</p>
                <div class="space-y-2">
                    @foreach ($filterData['tags'] as $tag)
                        <label class="flex items-center gap-3 rounded-2xl border border-slate-100 px-3 py-2 text-sm text-slate-700">
                            <input type="checkbox" name="tags[]" value="{{ $tag['id'] }}" class="rounded border-slate-300 text-sky-600 focus:ring-sky-500" @checked(in_array($tag['id'], $filters['tags'] ?? [], true))>
                            <span class="inline-flex h-2.5 w-2.5 rounded-full" style="background-color: {{ $tag['color'] ?: '#0ea5e9' }}"></span>
                            <span>{{ $tag['name'] }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="space-y-3">
            <p class="text-sm font-bold text-slate-900">Disponibilidad</p>
            <div class="space-y-2">
                <label class="flex items-center gap-3 rounded-2xl border border-slate-100 px-3 py-2 text-sm text-slate-700">
                    <input type="checkbox" name="in_stock" value="1" class="rounded border-slate-300 text-sky-600 focus:ring-sky-500" @checked(! empty($filters['in_stock']))>
                    <span>Solo productos con stock</span>
                </label>
                <label class="flex items-center gap-3 rounded-2xl border border-slate-100 px-3 py-2 text-sm text-slate-700">
                    <input type="checkbox" name="on_sale" value="1" class="rounded border-slate-300 text-sky-600 focus:ring-sky-500" @checked(! empty($filters['on_sale']))>
                    <span>Solo productos en oferta</span>
                </label>
            </div>
        </div>

        @if (! empty($filterData['attributes']))
            <div class="space-y-4">
                <p class="text-sm font-bold text-slate-900">Atributos tecnicos</p>
                @foreach ($filterData['attributes'] as $attribute)
                    <div class="space-y-2">
                        <p class="text-sm font-semibold text-slate-700">{{ $attribute['name'] }}</p>
                        <div class="space-y-2">
                            @foreach ($attribute['values'] as $value)
                                <label class="flex items-center gap-3 rounded-2xl border border-slate-100 px-3 py-2 text-sm text-slate-700">
                                    <input
                                        type="checkbox"
                                        name="attributes[{{ $attribute['id'] }}][]"
                                        value="{{ $value['value'] }}"
                                        class="rounded border-slate-300 text-sky-600 focus:ring-sky-500"
                                        @checked(in_array($value['value'], $filters['attributes'][$attribute['id']] ?? [], true))
                                    >
                                    <span>{{ $value['label'] }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        @if (! empty($filterData['variantOptions']))
            <div class="space-y-4">
                <p class="text-sm font-bold text-slate-900">Opciones de variante</p>
                @foreach ($filterData['variantOptions'] as $group)
                    <div class="space-y-2">
                        <p class="text-sm font-semibold text-slate-700">{{ $group['name'] }}</p>
                        <div class="space-y-2">
                            @foreach ($group['values'] as $value)
                                <label class="flex items-center gap-3 rounded-2xl border border-slate-100 px-3 py-2 text-sm text-slate-700">
                                    <input type="checkbox" name="option_values[]" value="{{ $value['id'] }}" class="rounded border-slate-300 text-sky-600 focus:ring-sky-500" @checked(in_array($value['id'], $filters['option_values'] ?? [], true))>
                                    @if ($value['color_hex'])
                                        <span class="inline-flex h-3 w-3 rounded-full border border-slate-200" style="background-color: {{ $value['color_hex'] }}"></span>
                                    @endif
                                    <span>{{ $value['name'] }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <div class="space-y-3">
            <label for="{{ $mobile ? 'filter-sort-mobile' : 'filter-sort' }}" class="text-sm font-bold text-slate-900">Ordenar por</label>
            <select id="{{ $mobile ? 'filter-sort-mobile' : 'filter-sort' }}" name="sort" class="store-select">
                @foreach ($filterData['sortOptions'] ?? [] as $option)
                    <option value="{{ $option['value'] }}" @selected(($filters['sort'] ?? 'recent') === $option['value'])>{{ $option['label'] }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="iitec-btn-primary w-full">{{ $submitLabel }}</button>
    </form>
</div>
