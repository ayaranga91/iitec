@props([
    'title' => 'Sin resultados',
    'description' => 'Todavia no hay registros para mostrar.',
])

<div class="card-panel p-10 text-center">
    <h3 class="text-2xl font-black text-slate-950">{{ $title }}</h3>
    <p class="mt-3 text-sm leading-7 text-slate-600">{{ $description }}</p>
</div>
