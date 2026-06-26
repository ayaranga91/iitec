@props(['status'])

@php
    $map = [
        'pendiente' => 'bg-slate-200 text-slate-700',
        'enviado' => 'bg-sky-100 text-sky-700',
        'aprobado' => 'bg-emerald-100 text-emerald-700',
        'rechazado' => 'bg-rose-100 text-rose-700',
        'reembolsado' => 'bg-amber-100 text-amber-700',
    ];
@endphp

<span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold {{ $map[$status] ?? 'bg-slate-200 text-slate-700' }}">
    {{ ucfirst($status) }}
</span>
