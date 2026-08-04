@props(['severity'])

@php
    $classes = match ($severity) {
        'success' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
        'warning' => 'border-amber-200 bg-amber-50 text-amber-700',
        'danger' => 'border-rose-200 bg-rose-50 text-rose-700',
        default => 'border-sky-200 bg-sky-50 text-sky-700',
    };

    $label = match ($severity) {
        'success' => 'Exito',
        'warning' => 'Alerta',
        'danger' => 'Critica',
        default => 'Info',
    };
@endphp

<span {{ $attributes->class("inline-flex items-center rounded-full border px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.16em] {$classes}") }}>
    {{ $label }}
</span>
