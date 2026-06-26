@include('admin.partials.form-errors')

<div class="grid gap-6">
    <div class="card-panel p-6">
        <h3 class="text-xl font-black text-slate-950">Contenido</h3>
        <div class="mt-6 grid gap-6 md:grid-cols-2">
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">Título</label>
                <input name="title" type="text" value="{{ old('title', $article->title) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">Slug</label>
                <input name="slug" type="text" value="{{ old('slug', $article->slug) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">Autor</label>
                <select name="author_id" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    <option value="">Selecciona autor</option>
                    @foreach ($authors as $author)
                        <option value="{{ $author->id }}" @selected((string) old('author_id', $article->author_id) === (string) $author->id)>{{ $author->name }} ({{ $author->email }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">Categoría</label>
                <select name="blog_category_id" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    <option value="">Sin categoría</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) old('blog_category_id', $article->blog_category_id) === (string) $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">Estado</label>
                <select name="status" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    <option value="draft" @selected(old('status', $article->status) === 'draft')>Borrador</option>
                    <option value="published" @selected(old('status', $article->status) === 'published')>Publicado</option>
                </select>
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">Fecha de publicación</label>
                <input name="published_at" type="datetime-local" value="{{ old('published_at', optional($article->published_at)->format('Y-m-d\TH:i')) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div class="md:col-span-2">
                <label class="mb-2 block text-sm font-semibold text-slate-700">Extracto</label>
                <textarea name="excerpt" rows="3" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">{{ old('excerpt', $article->excerpt) }}</textarea>
            </div>
            <div class="md:col-span-2">
                <label class="mb-2 block text-sm font-semibold text-slate-700">Contenido</label>
                <textarea name="content" rows="10" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">{{ old('content', $article->content) }}</textarea>
            </div>
        </div>
    </div>

    <div class="card-panel p-6">
        <h3 class="text-xl font-black text-slate-950">Medios y SEO</h3>
        <div class="mt-6 grid gap-6 md:grid-cols-2">
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">Imagen principal</label>
                <input name="main_image" type="file" accept="image/*" class="w-full rounded-2xl border border-dashed border-stone-300 px-4 py-3 text-sm">
                @if ($article->main_image)
                    <p class="mt-2 text-xs text-slate-500">Actual: {{ $article->main_image }}</p>
                @endif
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">Schema type</label>
                <select name="schema_type" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    @foreach (['Article', 'BlogPosting', 'FAQPage'] as $schemaType)
                        <option value="{{ $schemaType }}" @selected(old('schema_type', $article->schema_type) === $schemaType)>{{ $schemaType }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">Meta title</label>
                <input name="meta_title" type="text" value="{{ old('meta_title', $article->meta_title) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">Canonical URL</label>
                <input name="canonical_url" type="url" value="{{ old('canonical_url', $article->canonical_url) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div class="md:col-span-2">
                <label class="mb-2 block text-sm font-semibold text-slate-700">Meta description</label>
                <textarea name="meta_description" rows="3" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">{{ old('meta_description', $article->meta_description) }}</textarea>
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">OG image</label>
                <input name="og_image" type="file" accept="image/*" class="w-full rounded-2xl border border-dashed border-stone-300 px-4 py-3 text-sm">
                @if ($article->og_image)
                    <p class="mt-2 text-xs text-slate-500">Actual: {{ $article->og_image }}</p>
                @endif
            </div>
        </div>
    </div>
</div>
