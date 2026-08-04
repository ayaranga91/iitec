@include('admin.partials.form-errors')

<div class="grid gap-6">
    <div class="card-panel p-6">
        <h3 class="text-xl font-black text-slate-950">1. Informacion general</h3>
        <div class="mt-6 grid gap-6 md:grid-cols-2">
            <div>
                <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">Nombre</label>
                <input id="name" name="name" type="text" value="{{ old('name', $coupon->name) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label for="code" class="mb-2 block text-sm font-semibold text-slate-700">Codigo</label>
                <input id="code" name="code" type="text" value="{{ old('code', $coupon->code) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm uppercase">
            </div>
            <div>
                <label for="type" class="mb-2 block text-sm font-semibold text-slate-700">Tipo</label>
                <select id="type" name="type" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    <option value="percent" @selected(old('type', $coupon->type) === 'percent')>Porcentaje</option>
                    <option value="fixed" @selected(old('type', $coupon->type) === 'fixed')>Monto fijo</option>
                </select>
            </div>
            <div>
                <label for="value" class="mb-2 block text-sm font-semibold text-slate-700">Valor</label>
                <input id="value" name="value" type="number" step="0.01" min="0.01" value="{{ old('value', $coupon->value) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div class="md:col-span-2">
                <label for="description" class="mb-2 block text-sm font-semibold text-slate-700">Descripcion</label>
                <textarea id="description" name="description" rows="4" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">{{ old('description', $coupon->description) }}</textarea>
            </div>
            <div class="flex items-center gap-3 pt-8">
                <input id="is_active" name="is_active" type="checkbox" value="1" @checked(old('is_active', $coupon->is_active)) class="h-5 w-5 rounded border-stone-300 text-orange-600">
                <label for="is_active" class="text-sm font-semibold text-slate-700">Cupon activo</label>
            </div>
        </div>
    </div>

    <div class="card-panel p-6">
        <h3 class="text-xl font-black text-slate-950">2. Reglas de uso</h3>
        <div class="mt-6 grid gap-6 md:grid-cols-2">
            <div>
                <label for="minimum_amount" class="mb-2 block text-sm font-semibold text-slate-700">Monto minimo</label>
                <input id="minimum_amount" name="minimum_amount" type="number" step="0.01" min="0" value="{{ old('minimum_amount', $coupon->minimum_amount) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label for="maximum_discount" class="mb-2 block text-sm font-semibold text-slate-700">Descuento maximo</label>
                <input id="maximum_discount" name="maximum_discount" type="number" step="0.01" min="0" value="{{ old('maximum_discount', $coupon->maximum_discount) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label for="usage_limit" class="mb-2 block text-sm font-semibold text-slate-700">Limite de usos</label>
                <input id="usage_limit" name="usage_limit" type="number" min="1" value="{{ old('usage_limit', $coupon->usage_limit) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
        </div>
    </div>

    <div class="card-panel p-6">
        <h3 class="text-xl font-black text-slate-950">3. Vigencia</h3>
        <div class="mt-6 grid gap-6 md:grid-cols-2">
            <div>
                <label for="starts_at" class="mb-2 block text-sm font-semibold text-slate-700">Inicio</label>
                <input id="starts_at" name="starts_at" type="datetime-local" value="{{ old('starts_at', $coupon->starts_at?->format('Y-m-d\\TH:i')) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label for="ends_at" class="mb-2 block text-sm font-semibold text-slate-700">Fin</label>
                <input id="ends_at" name="ends_at" type="datetime-local" value="{{ old('ends_at', $coupon->ends_at?->format('Y-m-d\\TH:i')) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
        </div>
    </div>
</div>
