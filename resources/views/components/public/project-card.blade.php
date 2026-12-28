@props(['title', 'category', 'href', 'location' => null, 'src' => null, 'alt' => '', 'demo' => false, 'drawing' => 'window'])

<article {{ $attributes->class('group relative') }}>
    <x-public.media :$src :$alt :$demo :$drawing class="aspect-[4/3] cut-corner"/>
    <h3 class="mt-4 text-lg font-extrabold leading-snug">
        <a href="{{ $href }}" class="after:absolute after:inset-0 group-hover:underline">{{ $title }}</a>
    </h3>
    <p class="mt-1 text-steel-dark">{{ $category }}@if ($location), {{ $location }}@endif</p>
</article>
