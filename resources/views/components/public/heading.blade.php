@props(['title', 'level' => 2])

<div {{ $attributes->class('max-w-2xl') }}>
    <h{{ $level }} class="{{ $level === 1 ? 'text-3xl md:text-[2.75rem]' : 'text-[1.75rem] md:text-[2.5rem]' }} font-extrabold leading-tight tracking-tight">{{ $title }}</h{{ $level }}>
    @if ($slot->hasActualContent())
        <p class="mt-4 text-base leading-relaxed opacity-80 md:text-lg">{{ $slot }}</p>
    @endif
</div>
