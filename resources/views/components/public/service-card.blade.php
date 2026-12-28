@props(['name', 'summary', 'href', 'src' => null, 'alt' => '', 'demo' => false, 'drawing' => 'window'])

<article {{ $attributes->class('group relative flex flex-col border border-line bg-white transition-colors hover:border-coal') }}>
    <x-public.media :$src :$alt :$demo :$drawing class="aspect-[4/3]"/>
    <div class="flex flex-1 flex-col p-6">
        <h3 class="text-xl font-extrabold">
            <a href="{{ $href }}" class="after:absolute after:inset-0">{{ $name }}</a>
        </h3>
        <p class="mt-2 flex-1 leading-relaxed text-steel-dark">{{ $summary }}</p>
        <p class="mt-5 font-bold text-copper-dark group-hover:underline" aria-hidden="true">Voir la prestation</p>
    </div>
</article>
