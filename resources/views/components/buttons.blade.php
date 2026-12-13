@props([
    'href' => null,
    'variant' => 'primary',
    'size' => 'md',
    'type' => 'button',
    'icon' => 'arrow-up-right',
])

@php
    $variantClass = match ($variant) {
        'dark' => 'btn-busiac-dark',
        'outline' => 'btn-busiac-outline',
        'ghost' => 'btn-busiac-ghost-light',
        default => 'btn-busiac-primary',
    };
    $sizeClass = $size === 'lg' ? 'btn-busiac-lg' : '';
    $classes = trim("btn-busiac {$variantClass} {$sizeClass}");
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
        @if($icon)
            <i data-lucide="{{ $icon }}"></i>
        @endif
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
        @if($icon)
            <i data-lucide="{{ $icon }}"></i>
        @endif
    </button>
@endif
