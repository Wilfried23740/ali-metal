@props(['service', 'sizes' => '(min-width: 64rem) 33vw, (min-width: 40rem) 50vw, 100vw'])

<article {{ $attributes->class('group relative flex flex-col border border-line bg-white transition-colors hover:border-coal') }}>
    <x-public.media :picture="$service->picture()" :alt="$service->image_alt" :demo="$service->image_is_demo" :drawing="$service->drawing()" :$sizes class="aspect-[4/3]"/>
    <div class="flex flex-1 flex-col p-6">
        <h3 class="text-xl font-extrabold">
            <a href="{{ route('services.show', $service->slug) }}" class="after:absolute after:inset-0">{{ $service->name }}</a>
        </h3>
        <p class="mt-2 flex-1 leading-relaxed text-steel-dark">{{ $service->summary }}</p>
        <p class="mt-5 font-bold text-copper-dark group-hover:underline" aria-hidden="true">Voir la prestation</p>
    </div>
</article>