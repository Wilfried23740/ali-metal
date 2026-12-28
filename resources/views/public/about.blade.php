@php($name = $company['name'])

<x-layouts.public title="À propos" :description="$name.' : menuiserie aluminium et métallique, vitrerie, ferronnerie et soudure. Entreprise basée à Yaoundé, chantiers dans tout le Cameroun.'">
    <x-public.page-header title="À propos">{{ $company['description'] }}</x-public.page-header>

    <section class="shell grid gap-6 py-16 md:py-24 lg:grid-cols-[1fr_1.6fr] lg:gap-16">
        <x-public.heading title="L'entreprise"/>
        <div class="whitespace-pre-line text-lg leading-relaxed text-steel-dark">@if ($company['about']){{ $company['about'] }}@else{{ $name }} est une entreprise de métallerie, de menuiserie aluminium et métallique, de vitrerie et de ferronnerie.

Elle fabrique, transforme et installe des ouvrages pour les particuliers, les commerces, les entreprises, les promoteurs, les architectes et les institutions.@endif</div>
    </section>

    @if ($services->isNotEmpty())
        <section class="bg-white py-16 md:py-24">
            <div class="shell grid gap-6 lg:grid-cols-[1fr_1.6fr] lg:gap-16">
                <x-public.heading title="Notre savoir-faire"/>
                <ul>
                    @foreach ($services as $service)
                        <li class="border-t border-line first:border-t-0">
                            <a href="{{ route('services.show', $service->slug) }}" class="block py-5 hover:text-copper-dark">
                                <span class="text-xl font-extrabold">{{ $service->name }}</span>
                                <span class="mt-1 block text-steel-dark">{{ $service->summary }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    <section class="shell grid gap-6 py-16 md:py-24 lg:grid-cols-[1fr_1.6fr] lg:gap-16">
        <x-public.heading title="Nos engagements"/>
        <ul class="space-y-5 text-lg leading-relaxed">
            <li><strong class="font-extrabold">Écouter avant de proposer.</strong> <span class="text-steel-dark">L'ouvrage part de votre besoin, du lieu et de l'usage prévu.</span></li>
            <li><strong class="font-extrabold">Dire clairement ce qui est prévu.</strong> <span class="text-steel-dark">Les travaux et leur prix sont précisés dans le devis.</span></li>
            <li><strong class="font-extrabold">Soigner la fabrication et la pose.</strong> <span class="text-steel-dark">Les ajustements et les finitions sont contrôlés avec vous à la livraison.</span></li>
        </ul>
    </section>

    @if ($company['area'])
        <section class="bg-white py-16 md:py-24">
            <div class="shell grid gap-6 lg:grid-cols-[1fr_1.6fr] lg:gap-16">
                <x-public.heading title="Zone d'intervention"/>
                <p class="text-lg leading-relaxed text-steel-dark">{{ $company['area'] }}. Indiquez la ville de votre chantier dans votre demande : nous étudions avec vous les conditions de déplacement.</p>
            </div>
        </section>
    @endif

    @include('public.partials.process')
    <x-public.call-to-action/>
</x-layouts.public>
