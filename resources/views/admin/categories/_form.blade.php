@include('admin.partials.form-errors')

<div class="grid gap-6">
    <div class="card-panel p-6">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h3 class="text-xl font-black text-slate-950">1. Informacion general</h3>
                <p class="mt-1 text-sm text-slate-500">Base estructural, jerarquia y contenido principal de la categoria.</p>
            </div>
        </div>

        <div class="mt-6 grid gap-6 md:grid-cols-2">
            <div>
                <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">Nombre</label>
                <input id="name" name="name" type="text" value="{{ old('name', $category->name) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label for="slug" class="mb-2 block text-sm font-semibold text-slate-700">Slug</label>
                <input id="slug" name="slug" type="text" value="{{ old('slug', $category->slug) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label for="parent_id" class="mb-2 block text-sm font-semibold text-slate-700">Categoria padre</label>
                <select id="parent_id" name="parent_id" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    <option value="">Sin categoria padre</option>
                    @foreach ($parents as $parent)
                        <option value="{{ $parent->id }}" @selected((string) old('parent_id', $category->parent_id) === (string) $parent->id)>{{ $parent->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="sort_order" class="mb-2 block text-sm font-semibold text-slate-700">Orden general</label>
                <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $category->sort_order ?? 0) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div class="md:col-span-2">
                <label for="short_description" class="mb-2 block text-sm font-semibold text-slate-700">Descripcion corta</label>
                <input id="short_description" name="short_description" type="text" value="{{ old('short_description', $category->short_description) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm" maxlength="255">
            </div>
            <div class="md:col-span-2">
                <label for="description" class="mb-2 block text-sm font-semibold text-slate-700">Descripcion larga</label>
                <textarea id="description" name="description" rows="5" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">{{ old('description', $category->description) }}</textarea>
            </div>
            <div class="flex items-center gap-3 pt-2">
                <input id="is_active" name="is_active" type="checkbox" value="1" @checked(old('is_active', $category->is_active)) class="h-5 w-5 rounded border-stone-300 text-orange-600">
                <label for="is_active" class="text-sm font-semibold text-slate-700">Categoria activa</label>
            </div>
        </div>
    </div>

    <div class="card-panel p-6">
        <h3 class="text-xl font-black text-slate-950">2. Visual</h3>
        <p class="mt-1 text-sm text-slate-500">Elementos graficos para menu, portada y pagina de categoria.</p>

        <div class="mt-6 grid gap-6 md:grid-cols-2">
            <div class="md:col-span-2">
                <label for="icon_svg" class="mb-2 block text-sm font-semibold text-slate-700">Icono SVG</label>
                <textarea id="icon_svg" name="icon_svg" rows="4" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm font-mono">{{ old('icon_svg', $category->icon_svg) }}</textarea>
            </div>
            <div>
                <label for="color" class="mb-2 block text-sm font-semibold text-slate-700">Color</label>
                <div class="flex items-center gap-3">
                    <input id="color" name="color" type="color" value="{{ old('color', $category->color ?: '#0ea5e9') }}" class="h-12 w-16 rounded-xl border border-stone-300 bg-white p-1">
                    <p class="text-sm text-slate-500">Usa un color representativo para menu y cards de categoria.</p>
                </div>
            </div>
            <div>
                <label for="image" class="mb-2 block text-sm font-semibold text-slate-700">Imagen de categoria</label>
                <input id="image" name="image" type="file" accept="image/*" class="w-full rounded-2xl border border-dashed border-stone-300 px-4 py-3 text-sm">
                @if ($category->image)
                    <p class="mt-2 text-xs text-slate-500">Actual: {{ $category->image }}</p>
                @endif
            </div>
            <div>
                <label for="image_menu" class="mb-2 block text-sm font-semibold text-slate-700">Imagen para menu</label>
                <input id="image_menu" name="image_menu" type="file" accept="image/*" class="w-full rounded-2xl border border-dashed border-stone-300 px-4 py-3 text-sm">
                @if ($category->image_menu)
                    <p class="mt-2 text-xs text-slate-500">Actual: {{ $category->image_menu }}</p>
                @endif
            </div>
            <div>
                <label for="banner" class="mb-2 block text-sm font-semibold text-slate-700">Banner de categoria</label>
                <input id="banner" name="banner" type="file" accept="image/*" class="w-full rounded-2xl border border-dashed border-stone-300 px-4 py-3 text-sm">
                @if ($category->banner)
                    <p class="mt-2 text-xs text-slate-500">Actual: {{ $category->banner }}</p>
                @endif
            </div>
        </div>
    </div>

    <div class="card-panel p-6">
        <h3 class="text-xl font-black text-slate-950">3. Navegacion</h3>
        <p class="mt-1 text-sm text-slate-500">Define donde aparece la categoria y con que prioridad comercial.</p>

        <div class="mt-6 grid gap-6 md:grid-cols-2">
            <div class="flex items-center gap-3">
                <input id="show_in_menu" name="show_in_menu" type="checkbox" value="1" @checked(old('show_in_menu', $category->show_in_menu)) class="h-5 w-5 rounded border-stone-300 text-orange-600">
                <label for="show_in_menu" class="text-sm font-semibold text-slate-700">Mostrar en menu</label>
            </div>
            <div class="flex items-center gap-3">
                <input id="show_in_home" name="show_in_home" type="checkbox" value="1" @checked(old('show_in_home', $category->show_in_home)) class="h-5 w-5 rounded border-stone-300 text-orange-600">
                <label for="show_in_home" class="text-sm font-semibold text-slate-700">Mostrar en home</label>
            </div>
            <div>
                <label for="menu_order" class="mb-2 block text-sm font-semibold text-slate-700">Orden menu</label>
                <input id="menu_order" name="menu_order" type="number" min="0" value="{{ old('menu_order', $category->menu_order ?? 0) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label for="home_order" class="mb-2 block text-sm font-semibold text-slate-700">Orden home</label>
                <input id="home_order" name="home_order" type="number" min="0" value="{{ old('home_order', $category->home_order ?? 0) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label for="featured_level" class="mb-2 block text-sm font-semibold text-slate-700">Nivel destacado</label>
                <select id="featured_level" name="featured_level" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    @foreach (\App\Models\Category::featuredLevels() as $level)
                        <option value="{{ $level }}" @selected(old('featured_level', $category->featured_level) === $level)>{{ ucfirst($level) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="button_text" class="mb-2 block text-sm font-semibold text-slate-700">Texto boton</label>
                <input id="button_text" name="button_text" type="text" value="{{ old('button_text', $category->button_text) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm" maxlength="50">
            </div>
            <div class="md:col-span-2">
                <label for="button_url" class="mb-2 block text-sm font-semibold text-slate-700">URL boton</label>
                <input id="button_url" name="button_url" type="url" value="{{ old('button_url', $category->button_url) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
        </div>
    </div>

    <div class="card-panel p-6">
        <h3 class="text-xl font-black text-slate-950">4. SEO</h3>
        <div class="mt-6 grid gap-6 md:grid-cols-2">
            <div>
                <label for="meta_title" class="mb-2 block text-sm font-semibold text-slate-700">Meta title</label>
                <input id="meta_title" name="meta_title" type="text" value="{{ old('meta_title', $category->meta_title) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label for="canonical_url" class="mb-2 block text-sm font-semibold text-slate-700">Canonical URL</label>
                <input id="canonical_url" name="canonical_url" type="url" value="{{ old('canonical_url', $category->canonical_url) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div class="md:col-span-2">
                <label for="meta_description" class="mb-2 block text-sm font-semibold text-slate-700">Meta description</label>
                <textarea id="meta_description" name="meta_description" rows="3" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">{{ old('meta_description', $category->meta_description) }}</textarea>
            </div>
            <div>
                <label for="og_image" class="mb-2 block text-sm font-semibold text-slate-700">Open Graph image</label>
                <input id="og_image" name="og_image" type="file" accept="image/*" class="w-full rounded-2xl border border-dashed border-stone-300 px-4 py-3 text-sm">
                @if ($category->og_image)
                    <p class="mt-2 text-xs text-slate-500">Actual: {{ $category->og_image }}</p>
                @endif
            </div>
        </div>
    </div>
</div>
