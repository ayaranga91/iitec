<x-app-layout>
    <x-slot name="header">
        <div class="mt-2 flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black text-slate-950">Colas y jobs</h1>
                <p class="mt-2 text-sm text-slate-500">Monitorea trabajos pendientes, errores y acciones de recuperacion.</p>
            </div>
        </div>
    </x-slot>

    <div class="panel-shell space-y-6">
        <div class="grid gap-4 md:grid-cols-2">
            <div class="card-panel p-6">
                <p class="text-sm font-semibold text-slate-500">Jobs pendientes</p>
                <p class="mt-3 text-3xl font-black text-slate-950">{{ $summary['pending_jobs'] }}</p>
            </div>
            <div class="card-panel border border-rose-200 bg-rose-50 p-6">
                <p class="text-sm font-semibold text-rose-700">Jobs fallidos</p>
                <p class="mt-3 text-3xl font-black text-rose-800">{{ $summary['failed_jobs'] }}</p>
            </div>
        </div>

        <div class="grid gap-6 xl:grid-cols-2">
            <section class="card-panel overflow-hidden">
                <div class="border-b border-stone-200 px-6 py-5">
                    <h2 class="text-lg font-black text-slate-950">Pendientes</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-stone-200 text-sm">
                        <thead class="bg-stone-50 text-left text-slate-500">
                            <tr>
                                <th class="px-6 py-4 font-semibold">ID</th>
                                <th class="px-6 py-4 font-semibold">Job</th>
                                <th class="px-6 py-4 font-semibold">Cola</th>
                                <th class="px-6 py-4 font-semibold">Intentos</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-200">
                            @forelse ($pendingJobs as $job)
                                <tr>
                                    <td class="px-6 py-4 font-semibold text-slate-900">{{ $job->id }}</td>
                                    <td class="px-6 py-4 text-slate-600">{{ $job->display_name }}</td>
                                    <td class="px-6 py-4 text-slate-600">{{ $job->queue }}</td>
                                    <td class="px-6 py-4 text-slate-900">{{ $job->attempts }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-6 py-10 text-center text-slate-500">No hay jobs pendientes.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="card-panel overflow-hidden">
                <div class="border-b border-stone-200 px-6 py-5">
                    <h2 class="text-lg font-black text-slate-950">Fallidos</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-stone-200 text-sm">
                        <thead class="bg-stone-50 text-left text-slate-500">
                            <tr>
                                <th class="px-6 py-4 font-semibold">Job</th>
                                <th class="px-6 py-4 font-semibold">Cola</th>
                                <th class="px-6 py-4 font-semibold">Fecha</th>
                                <th class="px-6 py-4 font-semibold">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-200">
                            @forelse ($failedJobs as $job)
                                <tr class="bg-rose-50/40">
                                    <td class="px-6 py-4 font-semibold text-slate-900">{{ $job->display_name }}</td>
                                    <td class="px-6 py-4 text-slate-600">{{ $job->queue }}</td>
                                    <td class="px-6 py-4 text-slate-600">{{ $job->failed_at }}</td>
                                    <td class="px-6 py-4">
                                        <div class="flex flex-wrap gap-3">
                                            <a href="{{ route('admin.queues.show', $job->uuid) }}" class="font-semibold text-slate-700 hover:text-slate-900">Ver error</a>
                                            <form action="{{ route('admin.queues.retry', $job->uuid) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="font-semibold text-orange-600 hover:text-orange-700">Reintentar</button>
                                            </form>
                                            <form action="{{ route('admin.queues.destroy', $job->uuid) }}" method="POST" onsubmit="return confirm('Se eliminara el job fallido. Deseas continuar?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="font-semibold text-rose-600 hover:text-rose-700">Eliminar</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-6 py-10 text-center text-slate-500">No hay jobs fallidos.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
