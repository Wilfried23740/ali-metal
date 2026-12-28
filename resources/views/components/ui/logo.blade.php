@props(['name' => config('app.name'), 'image' => null])

@if ($image)
    <img src="{{ $image }}" alt="{{ $name }}" {{ $attributes->class('h-10 w-auto') }}>
@else
    <span {{ $attributes->class('inline-flex items-center gap-2.5 text-xl font-extrabold tracking-tight') }}>
        <svg viewBox="0 0 20 24" class="h-6 w-5 shrink-0 text-copper" fill="currentColor" aria-hidden="true">
            <path d="M0 0h7v24H0zM10 0h10v7l-3 3h-7zM10 13h7v11h-7z"/>
        </svg>
        {{ $name }}
    </span>
@endif
