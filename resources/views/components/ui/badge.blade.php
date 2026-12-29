@props(['tone' => 'neutral'])

<span {{ $attributes->class([
    'inline-flex items-center rounded-sm px-2 py-1 text-xs font-bold',
    match ($tone) {
        'new' => 'bg-brand text-white',
        'success' => 'bg-success text-white',
        'info' => 'bg-sand text-sand-dark',
        'dark' => 'bg-coal text-paper',
        'demo' => 'border border-dashed border-steel-dark bg-white text-coal',
        default => 'bg-line text-coal',
    },
]) }}>{{ $slot }}</span>
