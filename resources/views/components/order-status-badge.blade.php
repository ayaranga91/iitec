@props(['status'])

@php
    $map = [
        'pendiente' => 'bg-slate-200 text-slate-700',
        'confirmado' => 'bg-sky-100 text-sky-700',
        'pagado' => 'bg-emerald-100 text-emerald-700',
        'preparando' => 'bg-amber-100 text-amber-700',
        'enviado' => 'bg-indigo-100 text-indigo-700',
        'entregado' => 'bg-green-100 text-green-700',
        'cancelado' => 'bg-rose-100 text-rose-700',
    ];
@endphp

<span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold {{ $map[$status] ?? 'bg-slate-200 text-slate-700' }}">
    {{ ucfirst($status) }}
</span>
