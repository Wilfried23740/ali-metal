@php
    $hero = \App\Support\Picture::from($company['hero_image']);
    $reasonPhoto = $projects->get(5)?->cover;
    $reasons = [
        'Des solutions sur mesure' => "Chaque ouvrage est défini d'après vos dimensions, votre usage et le style du bâtiment.",
        'Plusieurs métiers réunis' => 'Aluminium, métal, verre, ferronnerie et soudure : un seul interlocuteur pour vos ouvrages.',
        'Le soin des finitions' => "Ajustements, joints, soudures et surfaces font l'objet d'une attention particulière.",
        'Un accompagnement clair' => "De l'étude du besoin à la pose, vous savez à quelle étape se trouve votre projet.",
    ];
@endphp

<x-layouts.public :image="$company['hero_image_is_demo'] ? null : $hero" :schema="[\App\Support\Seo::business($company)]">
    @if ($intro && $hero)
        <x-public.doors :logo="\App\Support\Picture::from($company['logo'])?->url()"/>
    @endif
    <x-public.hero :title="$company['slogan'] ?: $company['name']" :picture="$hero" :alt="$company['hero_image_alt']">
        {{ $company['description'] }}
        <x-slot:actions>
            <x-ui.button :href="route('quote').'#devis'">Demander un devis</x-ui.button>
            <x-ui.button :href="route('projects.index')" variant="outline">Découvrir nos réalisations</x-ui.button>
        </x-slot:actions>
    </x-public.hero>

    @if ($products->isNotEmpty())
        <nav aria-label="Que cherchez-vous ?" class="grid sm:grid-cols-2">
            @foreach ([['Faire réaliser un ouvrage', 'Fabrication et pose sur mesure.', route('services.index'), 'on-dark bg-brand text-white hover:bg-brand-dark'], ['Acheter des matériaux', 'Voyez les prix, préparez votre liste.', route('products.index'), 'bg-sand hover:bg-line']] as [$title, $text, $url, $tone])
                <a href="{{ $url }}" class="group flex items-center justify-between gap-6 px-5 py-6 transition-colors md:px-12 md:py-9 {{ $tone }}">
                    <span><span class="block text-xl font-extrabold tracking-tight md:text-2xl">{{ $title }}</span><span class="mt-1 block">{{ $text }}</span></span>
                    <span aria-hidden="true" class="text-2xl transition-transform duration-300 group-hover:translate-x-2">→</span>
                </a>
            @endforeach
        </nav>
    @endif

    @if ($services->isNotEmpty())
        <x-public.trades :$services/>
    @endif

    <x-public.plan/>

    @if ($projects->isNotEmpty())
        <section class="bg-white py-14 md:py-20">
            <div class="shell">
                <div class="mb-8 flex flex-wrap items-end justify-between gap-5">
                    <x-public.heading title="Nos réalisations"/>
                    <x-ui.button :href="route('projects.index')" variant="outline">Voir tout le portfolio</x-ui.button>
                </div>
                <x-public.mosaic :projects="$projects->take(5)"/>
            </div>
        </section>
    @endif

    @if ($products->isNotEmpty())
        <section class="shell py-14 md:py-20">
            <div class="flex flex-wrap items-end justify-between gap-6">
                <x-public.heading title="En boutique">Le matériel pour vos propres chantiers.</x-public.heading>
                <x-ui.button :href="route('products.index')" variant="outline">Voir tous les matériaux</x-ui.button>
            </div>
            <div class="mt-8 grid grid-cols-2 gap-3 md:gap-6 lg:grid-cols-4">
                @foreach ($products as $product)<x-public.product-card :$product/>@endforeach
            </div>
        </section>
    @endif

    <section class="grid {{ $reasonPhoto ? 'lg:grid-cols-[1fr_1.1fr]' : '' }}">
        @if ($reasonPhoto)
            <x-public.media :picture="$reasonPhoto->picture()" :alt="$reasonPhoto->alt" sizes="(min-width: 64rem) 48vw, 100vw" class="aspect-[4/3] lg:aspect-auto lg:h-full lg:[&>img]:absolute"/>
        @endif
        <div class="{{ $reasonPhoto ? 'px-5 md:px-12 lg:pl-20' : 'shell' }} py-14 md:py-20">
            <x-public.heading :title="'Pourquoi choisir '.$company['name'].' ?'">{{ $company['name'] }}@if ($company['city']), entreprise basée à {{ $company['city'] }},@endif intervient dans tout le Cameroun, pour les maisons, les commerces et les bureaux.</x-public.heading>
            <dl class="mt-6 grid max-w-3xl gap-x-10 {{ $reasonPhoto ? '' : 'sm:grid-cols-2' }}">
                @foreach ($reasons as $title => $text)
                    <div class="border-t border-line py-4">
                        <dt class="text-lg font-extrabold">{{ $title }}</dt>
                        <dd class="mt-1 leading-relaxed text-steel-dark">{{ $text }}</dd>
                    </div>
                @endforeach
            </dl>
            <p><a href="{{ route('about') }}" class="inline-flex min-h-11 items-center font-bold text-brand-dark underline">Découvrir l'entreprise</a></p>
        </div>
    </section>

    @include('public.partials.process')
    <x-public.call-to-action :$whatsapp/>
</x-layouts.public>
