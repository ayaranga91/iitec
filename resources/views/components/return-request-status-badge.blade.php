@props(['status'])

@php
    $classes = match ($status) {
        'pending' => 'border-amber-200 bg-amber-50 text-amber-700',
        'approved' => 'border-sky-200 bg-sky-50 text-sky-700',
        'rejected' => 'border-rose-200 bg-rose-50 text-rose-700',
        'received' => 'border-violet-200 bg-violet-50 text-violet-700',
        'completed' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
        default => 'border-stone-200 bg-stone-50 text-stone-700',
    };

    $label = match ($status) {
        'pending' => 'Pendiente',
        'approved' => 'Aprobada',
        'rejected' => 'Rechazada',
        'received' => 'Recibida',
        'completed' => 'Completada',
        default => ucfirst((string) $status),
    };
@endphp

<span {{ $attributes->class("inline-flex items-center rounded-full border px-3 py-1 text-xs font-semibold {$classes}") }}>
    {{ $label }}
</span>
