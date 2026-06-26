<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-black text-slate-950">Editar artículo</h1>
            <p class="mt-2 text-sm text-slate-500">Actualiza publicación, SEO y estructura editorial.</p>
        </div>
    </x-slot>

    <div class="panel-shell">
        <form action="{{ route('admin.blog.update', $article) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')
            @include('admin.blog._form')
            <div class="flex gap-3">
                <button type="submit" class="btn-primary">Actualizar</button>
                <a href="{{ route('admin.blog.index') }}" class="btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</x-app-layout>
