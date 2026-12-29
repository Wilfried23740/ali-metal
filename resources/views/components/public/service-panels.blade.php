{{-- Prestations en panneaux hauts, comme des vantaux : celui que l'on survole s'élargit. --}}
@props(['services'])

<ul {{ $attributes->class('panels') }} data-reveal>
    @foreach ($services as $service)
        <li class="tile group relative overflow-hidden bg-coal-soft">
            <x-public.media :picture="$service->picture()" :alt="$service->image_alt" :drawing="$service->drawing()" sizes="(min-width: 64rem) 40rem, 50vw" class="!absolute inset-0"/>
            <div class="tile-caption">
                <h3 class="text-base font-extrabold leading-tight md:text-lg"><a href="{{ route('services.show', $service->slug) }}" class="after:absolute after:inset-0">{{ $service->name }}</a></h3>
            </div>
        </li>
    @endforeach
</ul>
