@props(['variant' => 'primary', 'href' => null, 'type' => 'button', 'size' => 'md'])

@php
    $classes = [
        'inline-flex items-center justify-center gap-2 rounded-sm font-bold transition-colors duration-200',
        'disabled:cursor-not-allowed disabled:opacity-50',
        match ($size) {
            'sm' => 'min-h-11 px-4 text-sm',
            default => 'min-h-12 px-6 text-base',
        },
        match ($variant) {
            'dark' => 'bg-coal text-paper hover:bg-coal-soft active:bg-ink',
            'outline' => 'border border-current hover:bg-current/10 active:bg-current/20',
            'danger' => 'bg-danger text-white hover:bg-danger/90 active:bg-danger/80',
            default => 'bg-copper text-ink hover:bg-copper-light active:bg-copper',
        },
    ];
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->class($classes) }}>{{ $slot }}</button>
@endif
