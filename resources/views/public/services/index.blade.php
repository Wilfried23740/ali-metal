<x-layouts.public title="Nos prestations" description="Menuiserie aluminium et métallique, vitrerie, façades vitrées, ferronnerie et soudure : découvrez nos prestations sur mesure à Yaoundé et au Cameroun.">
    <x-public.page-header title="Nos prestations">Choisissez votre type d'ouvrage, ou décrivez-nous directement votre projet.</x-public.page-header>

    <div class="shell divide-y divide-line">
        @forelse ($services as $service)
            <article class="grid items-center gap-8 py-12 md:py-16 lg:grid-cols-2 lg:gap-16">
                <x-public.media :picture="$service->picture()" :alt="$service->image_alt" :demo="$service->image_is_demo" :drawing="$service->drawing()" :eager="$loop->first" sizes="(min-width: 64rem) 50vw, 100vw" class="aspect-[4/3]"/>
                <div>
                    <h2 class="text-3xl font-extrabold tracking-tight"><a href="{{ route('services.show', $service->slug) }}" class="hover:underline">{{ $service->name }}</a></h2>
                    <p class="mt-3 text-lg leading-relaxed text-steel-dark">{{ $service->summary }}</p>
                    @if ($service->works)
                        <ul class="mt-5 list-disc columns-1 gap-8 pl-5 leading-loose marker:text-copper sm:columns-2">
                            @foreach ($service->works as $work)
                                <li class="break-inside-avoid">{{ $work }}</li>
                            @endforeach
                        </ul>
                    @endif
                    <div class="mt-7 flex flex-col gap-3 sm:flex-row">
                        <x-ui.button :href="route('contact', ['prestation' => $service->slug]).'#devis'" :aria-label="'Demander un devis : '.$service->name">Demander un devis</x-ui.button>
                        <x-ui.button :href="route('services.show', $service->slug)" variant="outline" :aria-label="'En savoir plus : '.$service->name">En savoir plus</x-ui.button>
                    </div>
                </div>
            </article>
        @empty
            <p class="py-20 text-lg">Nos prestations seront bientôt présentées ici. <a href="{{ route('contact') }}" class="font-bold text-copper-dark underline">Contactez-nous</a> pour parler de votre projet.</p>
        @endforelse
    </div>
</x-layouts.public>
