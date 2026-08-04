@include('admin.partials.form-errors')

<div class="grid gap-6 md:grid-cols-2">
    <div>
        <label class="mb-2 block text-sm font-semibold text-slate-700">Nombre</label>
        <input name="name" type="text" value="{{ old('name', $rule->name) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
    </div>
    <div>
        <label class="mb-2 block text-sm font-semibold text-slate-700">Tipo de utilidad</label>
        <select name="profit_type" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            <option value="percent" @selected(old('profit_type', $rule->profit_type) === 'percent')>Porcentaje</option>
            <option value="fixed" @selected(old('profit_type', $rule->profit_type) === 'fixed')>Monto fijo</option>
        </select>
    </div>
    <div>
        <label class="mb-2 block text-sm font-semibold text-slate-700">Costo mínimo</label>
        <input name="min_cost" type="number" step="0.01" min="0" value="{{ old('min_cost', $rule->min_cost) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
    </div>
    <div>
        <label class="mb-2 block text-sm font-semibold text-slate-700">Costo máximo</label>
        <input name="max_cost" type="number" step="0.01" min="0" value="{{ old('max_cost', $rule->max_cost) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm" placeholder="Vacío = sin tope">
    </div>
    <div>
        <label class="mb-2 block text-sm font-semibold text-slate-700">Valor de utilidad</label>
        <input name="profit_value" type="number" step="0.01" min="0" value="{{ old('profit_value', $rule->profit_value) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
    </div>
    <div>
        <label class="mb-2 block text-sm font-semibold text-slate-700">Redondeo</label>
        <select name="round_to" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            @foreach (['none' => 'Sin redondeo', '0.50' => 'A 0.50', '1.00' => 'A 1.00', '5.00' => 'A 5.00', '10.00' => 'A 10.00'] as $value => $label)
                <option value="{{ $value }}" @selected(old('round_to', $rule->round_to) === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="mb-2 block text-sm font-semibold text-slate-700">Orden</label>
        <input name="sort_order" type="number" min="0" value="{{ old('sort_order', $rule->sort_order) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
    </div>
    <div class="flex items-center gap-3 pt-8">
        <input id="is_active" name="is_active" type="checkbox" value="1" @checked(old('is_active', $rule->is_active)) class="h-5 w-5 rounded border-stone-300 text-orange-600">
        <label for="is_active" class="text-sm font-semibold text-slate-700">Regla activa</label>
    </div>
</div>
