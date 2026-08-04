@props([
    'section',
    'fullWidth' => false,
])

@php
    $style = $section['style'] ?? [];
    $marginTopMap = [
        'none' => 'mt-0',
        'small' => 'mt-4 md:mt-6',
        'normal' => 'mt-8 md:mt-10',
        'large' => 'mt-12 md:mt-16',
    ];
    $marginBottomMap = [
        'none' => 'mb-0',
        'small' => 'mb-4 md:mb-6',
        'normal' => 'mb-8 md:mb-10',
        'large' => 'mb-12 md:mb-16',
    ];
    $paddingMap = [
        'none' => '',
        'small' => 'py-4 md:py-6',
        'normal' => 'py-8 md:py-10',
        'large' => 'py-12 md:py-16',
    ];
    $visibilityClasses = collect([
        ($style['visible_on_mobile'] ?? true) ? null : 'hidden md:block',
        ($style['visible_on_desktop'] ?? true) ? null : 'md:hidden',
    ])->filter()->implode(' ');
    $wrapperClasses = collect([
        $marginTopMap[$style['margin_top'] ?? 'normal'] ?? $marginTopMap['normal'],
        $marginBottomMap[$style['margin_bottom'] ?? 'normal'] ?? $marginBottomMap['normal'],
        $paddingMap[$style['padding'] ?? 'normal'] ?? $paddingMap['normal'],
        $visibilityClasses,
    ])->filter()->implode(' ');
    $containerClass = $fullWidth ? '' : 'container-shell';
    $inlineStyle = collect([
        ! empty($style['background_color']) ? 'background: '.$style['background_color'] : null,
        ! empty($style['text_color']) ? 'color: '.$style['text_color'] : null,
    ])->filter()->implode('; ');
@endphp

<section class="{{ $wrapperClasses }}" @if ($inlineStyle) style="{{ $inlineStyle }}" @endif>
    <div class="{{ $containerClass }}">
        {{ $slot }}
    </div>
</section>
