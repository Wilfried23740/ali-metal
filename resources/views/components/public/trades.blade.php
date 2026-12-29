{{-- Métiers : une liste, et la photo du métier choisi (à droite sur ordinateur, sous le nom sur mobile). --}}
@props(['services'])

@php
    $count = [2 => 'Deux', 'Trois', 'Quatre', 'Cinq', 'Six', 'Sept', 'Huit'][$services->count()] ?? null;
    $title = $count ? "$count métiers, un\u{a0}seul interlocuteur" : 'Nos prestations';
@endphp

<section x-data="trades" class="on-dark trades bg-coal text-paper">
    <div class="trades-list">
        <x-public.heading :$title/>
        <ul class="mt-6 border-b border-coal-soft lg:mt-8">
            @foreach ($services as $service)
                <li class="trade {{ $loop->first ? 'is-active' : '' }}" :class="{ 'is-active': active === {{ $loop->index }}, 'is-before': before === {{ $loop->index }} }">
                    <h3><button type="button" id="metier-{{ $loop->index }}" @click="pick({{ $loop->index }})" aria-expanded="{{ $loop->first ? 'true' : 'false' }}" :aria-expanded="active === {{ $loop->index }}" aria-controls="metier-{{ $loop->index }}-detail">{{ $service->name }}</button></h3>
                    <div id="metier-{{ $loop->index }}-detail" class="trade-detail">
                        <div>
                            <div class="trade-photo"><x-public.media :picture="$service->picture()" :alt="$service->image_alt" :drawing="$service->drawing()" sizes="(min-width: 64rem) 56vw, 100vw" class="size-full"/></div>
                            <p class="max-w-lg leading-relaxed text-line">{{ $service->summary }}</p>
                            <a href="{{ route('services.show', $service->slug) }}" class="mb-3 inline-flex min-h-11 items-center font-bold text-brand-light underline underline-offset-4">Voir la prestation<span class="sr-only"> {{ $service->name }}</span></a>
                        </div>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
</section>
