@include('admin.partials.form-errors')

<div class="grid gap-6">
    <div class="card-panel p-6">
        <h3 class="text-xl font-black text-slate-950">1. Cobertura</h3>
        <div class="mt-6 grid gap-6 md:grid-cols-2">
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">Nombre</label>
                <input name="name" type="text" value="{{ old('name', $shippingZone->name) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">Departamento</label>
                <input name="department" type="text" value="{{ old('department', $shippingZone->department) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">Provincia</label>
                <input name="province" type="text" value="{{ old('province', $shippingZone->province) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">Distrito</label>
                <input name="district" type="text" value="{{ old('district', $shippingZone->district) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div class="flex items-center gap-3 pt-8">
                <input name="is_active" type="checkbox" value="1" @checked(old('is_active', $shippingZone->is_active)) class="h-5 w-5 rounded border-stone-300 text-orange-600">
                <label class="text-sm font-semibold text-slate-700">Zona activa</label>
            </div>
        </div>
    </div>

    <div class="card-panel p-6">
        <h3 class="text-xl font-black text-slate-950">2. Costos</h3>
        <div class="mt-6 grid gap-6 md:grid-cols-2">
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">Costo</label>
                <input name="cost" type="number" step="0.01" min="0" value="{{ old('cost', $shippingZone->cost) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">Envio gratis desde</label>
                <input name="free_from" type="number" step="0.01" min="0" value="{{ old('free_from', $shippingZone->free_from) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
        </div>
    </div>
</div>
