@php
    $heightClass = match ((int) ($limit ?? 8)) {
        4 => 'h-4',
        6 => 'h-6',
        8 => 'h-8',
        10 => 'h-10',
        12 => 'h-12',
        16 => 'h-16',
        default => 'h-8',
    };
@endphp

<div class="{{ $heightClass }}"></div>
