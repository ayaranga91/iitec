<x-app-layout>
    <x-slot name="header">
        <div class="mt-2 flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black text-slate-950">Detalle de job fallido</h1>
                <p class="mt-2 text-sm text-slate-500">Analiza el error y toma accion sobre el trabajo en cola.</p>
            </div>
        </div>
    </x-slot>

    <div class="panel-shell space-y-6">
        <div class="card-panel p-6">
            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <p class="text-sm font-semibold text-slate-500">UUID</p>
                    <p class="mt-2 break-all font-mono text-sm text-slate-900">{{ $job->uuid }}</p>
                </div>
                <div>
                    <p class="text-sm font-semibold text-slate-500">Job</p>
                    <p class="mt-2 text-sm font-semibold text-slate-900">{{ $job->display_name }}</p>
                </div>
                <div>
                    <p class="text-sm font-semibold text-slate-500">Conexion</p>
                    <p class="mt-2 text-sm text-slate-900">{{ $job->connection }}</p>
                </div>
                <div>
                    <p class="text-sm font-semibold text-slate-500">Cola</p>
                    <p class="mt-2 text-sm text-slate-900">{{ $job->queue }}</p>
                </div>
            </div>
        </div>

        <div class="card-panel p-6">
            <h2 class="text-lg font-black text-slate-950">Error registrado</h2>
            <pre class="mt-4 overflow-x-auto rounded-3xl bg-slate-950 p-5 text-xs leading-6 text-slate-100">{{ $job->exception }}</pre>
        </div>
    </div>
</x-app-layout>
