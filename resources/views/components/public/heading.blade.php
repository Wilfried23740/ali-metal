@props(['title', 'level' => 2])

<div {{ $attributes->class('max-w-2xl') }}>
    <h{{ $level }} class="text-3xl font-extrabold leading-tight tracking-tight md:text-5xl">{{ $title }}</h{{ $level }}>
    @if ($slot->hasActualContent())
        <p class="mt-4 text-lg leading-relaxed opacity-80">{{ $slot }}</p>
    @endif
</div>
