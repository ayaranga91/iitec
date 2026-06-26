@props(['active' => false, 'on' => 'Activo', 'off' => 'Inactivo'])

<span @class([
    'inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold',
    'bg-emerald-100 text-emerald-700' => $active,
    'bg-slate-200 text-slate-600' => ! $active,
])>
    {{ $active ? $on : $off }}
</span>
