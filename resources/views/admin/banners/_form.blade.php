@include('admin.partials.form-errors')

<div class="grid gap-6">
    <div class="card-panel p-6">
        <p class="section-kicker">Seccion 1</p>
        <h3 class="mt-2 text-xl font-black text-slate-950">Contenido</h3>
        <div class="mt-6 grid gap-6 md:grid-cols-2">
            <div>
                <label for="title" class="mb-2 block text-sm font-semibold text-slate-700">Titulo</label>
                <input id="title" name="title" type="text" value="{{ old('title', $banner->title) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label for="subtitle" class="mb-2 block text-sm font-semibold text-slate-700">Subtitulo</label>
                <input id="subtitle" name="subtitle" type="text" value="{{ old('subtitle', $banner->subtitle) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div class="md:col-span-2">
                <label for="description" class="mb-2 block text-sm font-semibold text-slate-700">Descripcion</label>
                <textarea id="description" name="description" rows="4" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">{{ old('description', $banner->description) }}</textarea>
            </div>
            <div>
                <label for="button_text" class="mb-2 block text-sm font-semibold text-slate-700">Texto boton</label>
                <input id="button_text" name="button_text" type="text" value="{{ old('button_text', $banner->button_text) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label for="button_url" class="mb-2 block text-sm font-semibold text-slate-700">URL boton</label>
                <input id="button_url" name="button_url" type="url" value="{{ old('button_url', $banner->button_url) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
        </div>
    </div>

    <div class="card-panel p-6">
        <p class="section-kicker">Seccion 2</p>
        <h3 class="mt-2 text-xl font-black text-slate-950">Visual</h3>
        <div class="mt-6 grid gap-6 md:grid-cols-2">
            <div>
                <label for="image" class="mb-2 block text-sm font-semibold text-slate-700">Imagen</label>
                <input id="image" name="image" type="file" accept="image/*" class="w-full rounded-2xl border border-dashed border-stone-300 px-4 py-3 text-sm">
                @if ($banner->image)
                    <p class="mt-2 text-xs text-slate-500">Actual: {{ $banner->image }}</p>
                @endif
            </div>
            <div>
                <label for="alt_text" class="mb-2 block text-sm font-semibold text-slate-700">ALT SEO</label>
                <input id="alt_text" name="alt_text" type="text" value="{{ old('alt_text', $banner->alt_text) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label for="background_color" class="mb-2 block text-sm font-semibold text-slate-700">Color fondo</label>
                <input id="background_color" name="background_color" type="text" value="{{ old('background_color', $banner->background_color) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm" placeholder="#eff6ff">
            </div>
            <div>
                <label for="text_color" class="mb-2 block text-sm font-semibold text-slate-700">Color texto</label>
                <input id="text_color" name="text_color" type="text" value="{{ old('text_color', $banner->text_color) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm" placeholder="#0f172a">
            </div>
        </div>
    </div>

    <div class="card-panel p-6">
        <p class="section-kicker">Seccion 3</p>
        <h3 class="mt-2 text-xl font-black text-slate-950">Ubicacion y vigencia</h3>
        <div class="mt-6 grid gap-6 md:grid-cols-2">
            <div>
                <label for="placement" class="mb-2 block text-sm font-semibold text-slate-700">Ubicacion</label>
                <select id="placement" name="placement" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    @foreach ($placements as $value => $label)
                        <option value="{{ $value }}" @selected(old('placement', $banner->placement) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="sort_order" class="mb-2 block text-sm font-semibold text-slate-700">Orden</label>
                <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $banner->sort_order ?? 0) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label for="starts_at" class="mb-2 block text-sm font-semibold text-slate-700">Fecha inicio</label>
                <input id="starts_at" name="starts_at" type="datetime-local" value="{{ old('starts_at', $banner->starts_at?->format('Y-m-d\\TH:i')) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label for="ends_at" class="mb-2 block text-sm font-semibold text-slate-700">Fecha fin</label>
                <input id="ends_at" name="ends_at" type="datetime-local" value="{{ old('ends_at', $banner->ends_at?->format('Y-m-d\\TH:i')) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <label class="flex items-center gap-3 rounded-2xl border border-stone-200 px-4 py-4 text-sm font-semibold text-slate-700 md:col-span-2">
                <input id="is_active" name="is_active" type="checkbox" value="1" @checked(old('is_active', $banner->is_active)) class="h-5 w-5 rounded border-stone-300 text-orange-600">
                Banner activo
            </label>
        </div>
    </div>

    <div class="card-panel p-6">
        <p class="section-kicker">Seccion 4</p>
        <h3 class="mt-2 text-xl font-black text-slate-950">Vista previa</h3>
        <div class="mt-6 overflow-hidden rounded-[1.75rem] border border-stone-200">
            <div class="min-h-[220px] p-6 md:p-8" @if(old('background_color', $banner->background_color)) style="background-color: {{ old('background_color', $banner->background_color) }}; color: {{ old('text_color', $banner->text_color ?: '#0f172a') }};" @endif>
                <p class="text-xs font-black uppercase tracking-[0.24em] opacity-70">{{ old('placement', $banner->placement ?: 'hero') }}</p>
                <h3 class="mt-4 text-3xl font-black leading-tight">{{ old('title', $banner->title ?: 'Titulo del banner') }}</h3>
                <p class="mt-3 max-w-2xl text-sm leading-7 opacity-90">{{ old('subtitle', $banner->subtitle ?: 'Subtitulo comercial para la vista previa.') }}</p>
                @if (old('description', $banner->description))
                    <p class="mt-3 max-w-2xl text-sm leading-7 opacity-75">{{ old('description', $banner->description) }}</p>
                @endif
                @if (old('button_text', $banner->button_text))
                    <span class="mt-6 inline-flex rounded-full border border-current px-5 py-2 text-sm font-semibold">{{ old('button_text', $banner->button_text) }}</span>
                @endif
            </div>
        </div>
    </div>
</div>
