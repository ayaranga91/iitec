@include('admin.partials.form-errors')

<div class="card-panel p-6">
    <div class="grid gap-6 md:grid-cols-2">
        <div class="md:col-span-2">
            <label class="mb-2 block text-sm font-semibold text-slate-700">Pregunta</label>
            <input name="question" type="text" value="{{ old('question', $faq->question) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
        </div>
        <div>
            <label class="mb-2 block text-sm font-semibold text-slate-700">Categoría</label>
            <input name="category" type="text" value="{{ old('category', $faq->category) }}" placeholder="nosotros, contacto, envios..." class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
        </div>
        <div>
            <label class="mb-2 block text-sm font-semibold text-slate-700">Estado</label>
            <select name="is_active" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                <option value="1" @selected((string) old('is_active', $faq->is_active ? '1' : '0') === '1')>Activa</option>
                <option value="0" @selected((string) old('is_active', $faq->is_active ? '1' : '0') === '0')>Inactiva</option>
            </select>
        </div>
        <div>
            <label class="mb-2 block text-sm font-semibold text-slate-700">Orden</label>
            <input name="sort_order" type="number" min="0" value="{{ old('sort_order', $faq->sort_order ?? 0) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
        </div>
        <div class="md:col-span-2">
            <label class="mb-2 block text-sm font-semibold text-slate-700">Respuesta</label>
            <textarea name="answer" rows="6" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">{{ old('answer', $faq->answer) }}</textarea>
        </div>
    </div>
</div>
