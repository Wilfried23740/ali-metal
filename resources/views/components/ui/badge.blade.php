@props(['tone' => 'neutral'])

<span {{ $attributes->class([
    'inline-flex items-center rounded-sm px-2 py-1 text-xs font-bold',
    match ($tone) {
        'new' => 'bg-copper text-ink',
        'success' => 'bg-success text-white',
        'info' => 'bg-glass text-glass-dark',
        'dark' => 'bg-coal text-paper',
        'demo' => 'border border-dashed border-steel-dark bg-white text-coal',
        default => 'bg-line text-coal',
    },
]) }}>{{ $slot }}</span>
