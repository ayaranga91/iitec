@php
    $height = match ((int) ($section['settings']['limit'] ?? 4)) {
        4 => 'h-4',
        6 => 'h-6',
        8 => 'h-8',
        10 => 'h-10',
        12 => 'h-12',
        16 => 'h-16',
        default => 'h-8',
    };
@endphp

<x-home-builder.block-shell :section="$section">
    <div class="{{ $height }}"></div>
</x-home-builder.block-shell>
