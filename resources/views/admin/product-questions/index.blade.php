<x-app-layout>
    <x-slot name="header">
        <div class="mt-2">
            <h1 class="text-2xl font-black text-slate-950">Preguntas de productos</h1>
            <p class="mt-2 text-sm text-slate-500">Revisa consultas de clientes, responde desde admin y decide que preguntas se publican en la ficha del producto.</p>
        </div>
    </x-slot>

    <div class="panel-shell space-y-6">
        <div class="card-panel p-6">
            <form method="GET" class="grid gap-4 md:grid-cols-5">
                <input type="search" name="product" value="{{ $filters['product'] ?? '' }}" placeholder="Buscar producto" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                <select name="status" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    <option value="">Todos los estados</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
                <input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                <input type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                <div class="flex gap-3">
                    <button class="btn-primary" type="submit">Filtrar</button>
                    <a href="{{ route('admin.product-questions.index') }}" class="btn-secondary">Limpiar</a>
                </div>
            </form>
        </div>

        @if ($questions->count())
            <div class="space-y-4">
                @foreach ($questions as $question)
                    <div class="card-panel p-6">
                        <div class="flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between">
                            <div class="space-y-3">
                                <div class="flex flex-wrap items-center gap-3">
                                    <h3 class="text-lg font-black text-slate-950">{{ $question->product?->name ?: 'Producto eliminado' }}</h3>
                                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold uppercase tracking-[0.2em] text-slate-600">{{ ucfirst($question->status) }}</span>
                                </div>
                                <p class="text-sm font-semibold text-slate-700">{{ $question->display_name }}</p>
                                <p class="text-xs uppercase tracking-[0.18em] text-slate-400">{{ optional($question->created_at)->format('d/m/Y H:i') }}</p>
                                <div class="rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm leading-7 text-slate-700">
                                    {{ $question->question }}
                                </div>
                                @if ($question->answer)
                                    <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm leading-7 text-emerald-900">
                                        <span class="font-semibold">Respuesta:</span> {{ $question->answer }}
                                    </div>
                                @endif
                                @if ($question->admin_note)
                                    <div class="rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                                        Nota admin: {{ $question->admin_note }}
                                    </div>
                                @endif
                            </div>

                            <div class="w-full max-w-sm space-y-3">
                                <form action="{{ route('admin.product-questions.update', $question) }}" method="POST" class="space-y-3">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                                        <option value="answered" @selected($question->status === 'answered')>Responder y publicar</option>
                                        <option value="rejected" @selected($question->status === 'rejected')>Rechazar</option>
                                    </select>
                                    <textarea name="answer" rows="4" placeholder="Escribe la respuesta publica para el cliente" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">{{ old('answer', $question->answer) }}</textarea>
                                    <textarea name="admin_note" rows="3" placeholder="Nota interna o motivo de rechazo" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">{{ old('admin_note', $question->admin_note) }}</textarea>
                                    <button type="submit" class="btn-primary w-full">Guardar gestion</button>
                                </form>

                                <x-admin.delete-button :action="route('admin.product-questions.destroy', $question)" message="Se eliminara esta pregunta del producto de forma permanente." />
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div>{{ $questions->links() }}</div>
        @else
            <x-admin.partials.empty-state title="Sin preguntas" description="Todavia no hay consultas registradas para moderar." />
        @endif
    </div>
</x-app-layout>
