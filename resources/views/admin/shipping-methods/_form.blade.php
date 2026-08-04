@include('admin.partials.form-errors')

<div class="grid gap-6">
    <div class="card-panel p-6">
        <h3 class="text-xl font-black text-slate-950">1. Informacion general</h3>
        <div class="mt-6 grid gap-6 md:grid-cols-2">
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">Nombre</label>
                <input name="name" type="text" value="{{ old('name', $shippingMethod->name) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">Slug</label>
                <input name="slug" type="text" value="{{ old('slug', $shippingMethod->slug) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">Tipo</label>
                <select name="type" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    <option value="delivery" @selected(old('type', $shippingMethod->type) === 'delivery')>Delivery</option>
                    <option value="pickup" @selected(old('type', $shippingMethod->type) === 'pickup')>Recojo</option>
                </select>
            </div>
            <div class="flex items-center gap-3 pt-8">
                <input name="is_active" type="checkbox" value="1" @checked(old('is_active', $shippingMethod->is_active)) class="h-5 w-5 rounded border-stone-300 text-orange-600">
                <label class="text-sm font-semibold text-slate-700">Metodo activo</label>
            </div>
            <div class="md:col-span-2">
                <label class="mb-2 block text-sm font-semibold text-slate-700">Descripcion</label>
                <textarea name="description" rows="4" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">{{ old('description', $shippingMethod->description) }}</textarea>
            </div>
        </div>
    </div>

    <div class="card-panel p-6">
        <h3 class="text-xl font-black text-slate-950">2. Costos y operacion</h3>
        <div class="mt-6 grid gap-6 md:grid-cols-2">
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">Costo base</label>
                <input name="base_cost" type="number" step="0.01" min="0" value="{{ old('base_cost', $shippingMethod->base_cost) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">Envio gratis desde</label>
                <input name="free_from" type="number" step="0.01" min="0" value="{{ old('free_from', $shippingMethod->free_from) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">Tiempo estimado</label>
                <input name="estimated_time" type="text" value="{{ old('estimated_time', $shippingMethod->estimated_time) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">Orden</label>
                <input name="sort_order" type="number" min="0" value="{{ old('sort_order', $shippingMethod->sort_order) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
        </div>
    </div>
</div>
