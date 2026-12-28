@php
    $hero = \App\Support\Picture::from($company['hero_image']);
    $reasons = [
        'Des solutions sur mesure' => "Chaque ouvrage est défini d'après vos dimensions, votre usage et le style du bâtiment.",
        'Plusieurs métiers réunis' => 'Aluminium, métal, verre, ferronnerie et soudure : un seul interlocuteur pour vos ouvrages.',
        'Le soin des finitions' => "Ajustements, joints, soudures et surfaces font l'objet d'une attention particulière.",
        'Un accompagnement clair' => "De l'étude du besoin à la pose, vous savez à quelle étape se trouve votre projet.",
    ];
@endphp

<x-layouts.public :image="$company['hero_image_is_demo'] ? null : $hero" :schema="[\App\Support\Seo::business($company)]">
    <x-public.hero :title="$company['slogan'] ?: $company['name']" :picture="$hero" :alt="$company['hero_image_alt']" :demo="(bool) $company['hero_image_is_demo']">
        {{ $company['description'] }}
        <x-slot:actions>
            <x-ui.button :href="route('contact').'#devis'">Demander un devis</x-ui.button>
            <x-ui.button :href="route('projects.index')" variant="outline">Découvrir nos réalisations</x-ui.button>
        </x-slot:actions>
    </x-public.hero>

    @if ($products->isNotEmpty())
        <nav aria-label="Que cherchez-vous ?" class="grid border-b border-line bg-white sm:grid-cols-2">
            @foreach ([['Faire réaliser un ouvrage', 'Fenêtres, portails, vitrines : fabrication et pose sur mesure.', route('services.index')], ['Acheter des matériaux', 'Aluminium, verre et accessoires : voyez les prix, préparez votre liste.', route('products.index')]] as [$title, $text, $url])
                <a href="{{ $url }}" class="group border-line px-5 py-7 transition-colors hover:bg-glass max-sm:first:border-b sm:first:border-r md:px-12 md:py-10">
                    <span class="block text-xl font-extrabold group-hover:underline md:text-2xl">{{ $title }} <span aria-hidden="true" class="text-copper-dark">→</span></span>
                    <span class="mt-2 block leading-relaxed text-steel-dark">{{ $text }}</span>
                </a>
            @endforeach
        </nav>
    @endif

    <section class="shell grid gap-6 py-16 md:py-24 lg:grid-cols-[1fr_1.2fr] lg:gap-16">
        <x-public.heading title="De l'atelier à la pose, sur tout le territoire"/>
        <div class="space-y-4 text-lg leading-relaxed text-steel-dark">
            <p>{{ $company['name'] }} fabrique, transforme et installe des ouvrages en aluminium, en métal et en verre, pour les maisons, les commerces, les bureaux et les bâtiments collectifs.</p>
            <p>@if ($company['city'])Basée à {{ $company['city'] }}, l'entreprise intervient aussi sur des chantiers dans les autres villes du Cameroun.@else L'entreprise intervient sur des chantiers dans tout le Cameroun.@endif</p>
            <p><a href="{{ route('about') }}" class="inline-flex min-h-11 items-center font-bold text-copper-dark underline">Découvrir l'entreprise</a></p>
        </div>
    </section>

    @if ($services->isNotEmpty())
        <section class="shell pb-16 md:pb-24">
            <x-public.heading title="Nos prestations"/>
            <x-public.services-grid :$services class="mt-10"/>
        </section>
    @endif

    @if ($projects->isNotEmpty())
        <section class="bg-white py-16 md:py-24">
            <div class="shell">
                <div class="flex flex-wrap items-end justify-between gap-6">
                    <x-public.heading title="Nos réalisations"/>
                    <x-ui.button :href="route('projects.index')" variant="outline">Voir tout le portfolio</x-ui.button>
                </div>
                <div class="mt-10 grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($projects as $project)
                        <x-public.project-card :$project/>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($products->isNotEmpty())
        <section class="shell pt-16 md:pt-24">
            <div class="flex flex-wrap items-end justify-between gap-6">
                <x-public.heading title="En boutique">Le matériel pour vos propres chantiers.</x-public.heading>
                <x-ui.button :href="route('products.index')" variant="outline">Voir tous les matériaux</x-ui.button>
            </div>
            <div class="mt-10 grid grid-cols-2 gap-3 md:gap-6 lg:grid-cols-4">
                @foreach ($products as $product)<x-public.product-card :$product/>@endforeach
            </div>
        </section>
    @endif

    <section class="shell grid gap-10 py-16 md:py-24 lg:grid-cols-[1fr_1.6fr] lg:gap-16">
        <x-public.heading :title="'Pourquoi choisir '.$company['name'].' ?'"/>
        <dl class="grid gap-x-10 sm:grid-cols-2">
            @foreach ($reasons as $title => $text)
                <div class="border-t border-steel py-6">
                    <dt class="text-xl font-extrabold">{{ $title }}</dt>
                    <dd class="mt-2 leading-relaxed text-steel-dark">{{ $text }}</dd>
                </div>
            @endforeach
        </dl>
    </section>

    @include('public.partials.process')
    <x-public.call-to-action :$whatsapp/>
</x-layouts.public>
