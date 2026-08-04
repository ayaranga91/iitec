<x-app-layout>
    <x-slot name="header">
        <div class="mt-2 flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black text-slate-950">Home Builder</h1>
                <p class="mt-2 text-sm text-slate-500">Organiza la portada con bloques reutilizables, activos por fecha y listos para contenido comercial real.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('home') }}" target="_blank" rel="noreferrer" class="btn-secondary">Ver Home</a>
                <a href="{{ route('admin.home-builder.create') }}" class="btn-primary">Nuevo bloque</a>
            </div>
        </div>
    </x-slot>

    <div class="panel-shell space-y-6">
        <div class="card-panel p-6">
            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                @foreach ($blocks as $block)
                    <div class="rounded-3xl border border-stone-200 bg-stone-50 p-4">
                        <p class="text-sm font-black text-slate-950">{{ $block['label'] }}</p>
                        <p class="mt-2 text-xs leading-6 text-slate-500">{{ $block['description'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="card-panel p-6">
            <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                <div>
                    <h2 class="text-lg font-black text-slate-950">Bloques activos y orden</h2>
                    <p class="mt-1 text-sm text-slate-500">Puedes mover tarjetas con drag & drop y luego guardar el nuevo orden.</p>
                </div>
                <form action="{{ route('admin.home-builder.reorder') }}" method="POST" id="home-builder-order-form" class="flex items-center gap-3">
                    @csrf
                    @method('PATCH')
                    <div id="home-builder-order-inputs"></div>
                    <button type="submit" class="btn-secondary">Guardar orden</button>
                </form>
            </div>
        </div>

        @if ($sections->isNotEmpty())
            <div id="home-builder-cards" class="grid gap-5">
                @foreach ($sections as $section)
                    <article
                        class="card-panel p-6"
                        data-home-section-card
                        data-section-id="{{ $section->id }}"
                        draggable="true"
                    >
                        <div class="flex flex-col gap-5 xl:flex-row xl:items-start xl:justify-between">
                            <div class="space-y-4">
                                <div class="flex flex-wrap items-center gap-3">
                                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-sky-100 text-sm font-black text-sky-700">
                                        {{ $section->sort_order }}
                                    </span>
                                    <div>
                                        <h2 class="text-lg font-black text-slate-950">{{ $section->title ?: \App\Models\HomeSection::types()[$section->type] }}</h2>
                                        <div class="mt-2 flex flex-wrap items-center gap-2 text-xs">
                                            <span class="rounded-full bg-stone-100 px-3 py-1 font-semibold text-slate-600">{{ \App\Models\HomeSection::types()[$section->type] ?? $section->type }}</span>
                                            <span class="rounded-full {{ $section->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-stone-200 text-slate-600' }} px-3 py-1 font-semibold">
                                                {{ $section->is_active ? 'Activo' : 'Inactivo' }}
                                            </span>
                                            <span class="rounded-full bg-orange-50 px-3 py-1 font-semibold text-orange-700">
                                                {{ $section->visible_on_mobile ? 'Visible mobile' : 'Oculto mobile' }} / {{ $section->visible_on_desktop ? 'Visible desktop' : 'Oculto desktop' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                @if ($section->subtitle || $section->description)
                                    <div class="space-y-2">
                                        @if ($section->subtitle)
                                            <p class="text-sm font-semibold text-slate-700">{{ $section->subtitle }}</p>
                                        @endif
                                        @if ($section->description)
                                            <p class="text-sm leading-7 text-slate-500">{{ $section->description }}</p>
                                        @endif
                                    </div>
                                @endif

                                <dl class="grid gap-3 text-sm text-slate-500 md:grid-cols-3">
                                    <div>
                                        <dt class="font-semibold text-slate-800">Ventana</dt>
                                        <dd>{{ $section->starts_at?->format('d/m/Y H:i') ?: 'Sin inicio' }} - {{ $section->ends_at?->format('d/m/Y H:i') ?: 'Sin fin' }}</dd>
                                    </div>
                                    <div>
                                        <dt class="font-semibold text-slate-800">Estilo</dt>
                                        <dd>Bg {{ $section->background_color ?: 'auto' }} / Txt {{ $section->text_color ?: 'auto' }}</dd>
                                    </div>
                                    <div>
                                        <dt class="font-semibold text-slate-800">Fuente de datos</dt>
                                        <dd>{{ $section->settings['source'] ?? 'Manual / configurado' }}</dd>
                                    </div>
                                </dl>
                            </div>

                            <div class="flex flex-wrap gap-2 xl:max-w-[420px] xl:justify-end">
                                <a href="{{ route('admin.home-builder.preview', $section) }}" class="inline-flex items-center rounded-xl border border-sky-200 px-3 py-2 text-sm font-semibold text-sky-700 transition hover:bg-sky-50">Preview</a>
                                <a href="{{ route('admin.home-builder.edit', $section) }}" class="inline-flex items-center rounded-xl border border-stone-300 px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-stone-50">Editar</a>
                                <form action="{{ route('admin.home-builder.duplicate', $section) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center rounded-xl border border-violet-200 px-3 py-2 text-sm font-semibold text-violet-700 transition hover:bg-violet-50">Duplicar</button>
                                </form>
                                <form action="{{ route('admin.home-builder.toggle', $section) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="inline-flex items-center rounded-xl border border-orange-200 px-3 py-2 text-sm font-semibold text-orange-700 transition hover:bg-orange-50">
                                        {{ $section->is_active ? 'Inactivar' : 'Activar' }}
                                    </button>
                                </form>
                                <form action="{{ route('admin.home-builder.move', [$section, 'up']) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="inline-flex items-center rounded-xl border border-stone-300 px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-stone-50">Subir</button>
                                </form>
                                <form action="{{ route('admin.home-builder.move', [$section, 'down']) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="inline-flex items-center rounded-xl border border-stone-300 px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-stone-50">Bajar</button>
                                </form>
                                <x-admin.delete-button :action="route('admin.home-builder.destroy', $section)" :message="'Se eliminara el bloque '.$section->title.'. Esta accion no se puede deshacer.'" />
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <x-admin.partials.empty-state title="Sin bloques en Home Builder" description="Crea tu primer bloque para empezar a reemplazar la portada estatica por una portada totalmente administrable." />
        @endif
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const list = document.getElementById('home-builder-cards');
                const inputs = document.getElementById('home-builder-order-inputs');

                if (!list || !inputs) {
                    return;
                }

                let draggedCard = null;

                const refreshOrderInputs = () => {
                    inputs.innerHTML = '';
                    [...list.querySelectorAll('[data-home-section-card]')].forEach((card, index) => {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = `order[${index}]`;
                        input.value = card.dataset.sectionId;
                        inputs.appendChild(input);
                    });
                };

                refreshOrderInputs();

                list.querySelectorAll('[data-home-section-card]').forEach((card) => {
                    card.addEventListener('dragstart', () => {
                        draggedCard = card;
                        card.classList.add('opacity-60');
                    });

                    card.addEventListener('dragend', () => {
                        card.classList.remove('opacity-60');
                        draggedCard = null;
                        refreshOrderInputs();
                    });

                    card.addEventListener('dragover', (event) => {
                        event.preventDefault();
                    });

                    card.addEventListener('drop', (event) => {
                        event.preventDefault();

                        if (!draggedCard || draggedCard === card) {
                            return;
                        }

                        const cards = [...list.querySelectorAll('[data-home-section-card]')];
                        const draggedIndex = cards.indexOf(draggedCard);
                        const targetIndex = cards.indexOf(card);

                        if (draggedIndex < targetIndex) {
                            card.after(draggedCard);
                        } else {
                            card.before(draggedCard);
                        }

                        refreshOrderInputs();
                    });
                });
            });
        </script>
    @endpush
</x-app-layout>
