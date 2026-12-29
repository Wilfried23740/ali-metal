@php
    $name = $company['name'];
    $hero = \App\Support\Picture::from($company['hero_image']);
    $illustrated = $services->filter(fn ($service) => $service->picture())->values();
    $photo = $illustrated->get(2) ?? $illustrated->last();
    $commitments = [
        'Écouter avant de proposer' => "L'ouvrage part de votre besoin, du lieu et de l'usage prévu.",
        'Dire clairement ce qui est prévu' => 'Les travaux et leur prix sont précisés dans le devis.',
        'Soigner la fabrication et la pose' => 'Les ajustements et les finitions sont contrôlés avec vous à la livraison.',
    ];
@endphp

<x-layouts.public title="À propos" :description="$name.' : menuiserie aluminium et métallique, vitrerie, ferronnerie et soudure. Chantiers :lieu.'">
    <x-public.page-header title="À propos" :picture="$hero" :alt="$company['hero_image_alt']">{{ $company['description'] }}</x-public.page-header>

    <section class="grid {{ $photo ? 'lg:grid-cols-[1.1fr_1fr]' : '' }}">
        <div class="{{ $photo ? 'px-5 md:px-12 lg:pl-[max(3rem,calc((100vw-80rem)/2+3rem))] lg:pr-16' : 'shell' }} flex flex-col justify-center py-14 md:py-20">
            <x-public.heading title="L'entreprise"/>
            <div class="mt-5 max-w-2xl whitespace-pre-line text-lg leading-relaxed text-steel-dark">@if ($company['about']){{ $company['about'] }}@else{{ $name }} est une entreprise de métallerie, de menuiserie aluminium et métallique, de vitrerie et de ferronnerie.

Elle fabrique, transforme et installe des ouvrages pour les particuliers, les commerces, les entreprises, les promoteurs, les architectes et les institutions.@endif</div>
            @if ($company['area'])
                <div class="mt-8 max-w-2xl border-l-3 border-brand pl-5">
                    <h2 class="text-xl font-extrabold">Zone d'intervention</h2>
                    <p class="mt-1 leading-relaxed text-steel-dark">{{ $company['area'] }}. Indiquez la ville de votre chantier dans votre demande : nous étudions avec vous les conditions de déplacement.</p>
                </div>
            @endif
        </div>
        @if ($photo)
            <x-public.media :picture="$photo->picture()" :alt="$photo->image_alt" sizes="(min-width: 64rem) 48vw, 100vw" class="aspect-[4/3] lg:aspect-auto lg:min-h-[34rem] lg:[&>img]:absolute"/>
        @endif
    </section>

    @if ($services->isNotEmpty())
        <section class="bg-white py-14 md:py-20">
            <div class="shell">
                <div class="mb-8 flex flex-wrap items-end justify-between gap-5">
                    <x-public.heading title="Notre savoir-faire"/>
                    <x-ui.button :href="route('services.index')" variant="outline">Voir les prestations</x-ui.button>
                </div>
                <x-public.service-panels :$services/>
            </div>
        </section>
    @endif

    <section class="bg-sand py-14 md:py-20">
        <div class="shell">
            <x-public.heading title="Nos engagements"/>
            <ul class="mt-8 grid gap-8 md:grid-cols-3" data-reveal>
                @foreach ($commitments as $title => $text)
                    <li class="border-t-2 border-brand pt-5"><h3 class="text-xl font-extrabold leading-snug">{{ $title }}</h3><p class="mt-2 leading-relaxed text-sand-dark">{{ $text }}</p></li>
                @endforeach
            </ul>
        </div>
    </section>

    @include('public.partials.process')
    <x-public.call-to-action/>
</x-layouts.public>
