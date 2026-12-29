<x-layouts.public title="Nos prestations" description="Menuiserie aluminium et métallique, vitrerie, façades vitrées, ferronnerie et soudure : découvrez nos prestations sur mesure :lieu.">
    <x-public.page-header title="Nos prestations">Choisissez votre type d'ouvrage, ou décrivez-nous directement votre projet.</x-public.page-header>

    @forelse ($services as $service)
        <article class="grid lg:grid-cols-2 {{ $loop->even ? 'bg-white' : '' }}">
            <x-public.media :picture="$service->picture()" :alt="$service->image_alt" :drawing="$service->drawing()" :eager="$loop->first" sizes="(min-width: 64rem) 50vw, 100vw" class="aspect-[4/3] lg:aspect-auto lg:min-h-[32rem] lg:[&>*:first-child]:absolute {{ $loop->even ? 'lg:order-2' : '' }}"/>
            <div class="flex flex-col justify-center px-5 py-10 md:px-12 lg:py-16 {{ $loop->even ? 'lg:pl-[max(3rem,calc((100vw-80rem)/2+3rem))] lg:pr-16' : 'lg:pl-16 lg:pr-[max(3rem,calc((100vw-80rem)/2+3rem))]' }}" data-reveal>
                <h2 class="text-[1.75rem] font-extrabold leading-tight tracking-tight md:text-4xl"><a href="{{ route('services.show', $service->slug) }}" class="hover:underline">{{ $service->name }}</a></h2>
                <p class="mt-3 text-lg leading-relaxed text-steel-dark">{{ $service->summary }}</p>
                @if ($service->works)
                    <ul class="mt-5 grid gap-x-8 gap-y-2 sm:grid-cols-2">
                        @foreach ($service->works as $work)
                            <li class="flex items-baseline gap-3"><span class="size-1.5 shrink-0 -translate-y-0.5 rotate-45 bg-brand" aria-hidden="true"></span>{{ $work }}</li>
                        @endforeach
                    </ul>
                @endif
                <div class="mt-7 flex flex-col gap-3 sm:flex-row">
                    <x-ui.button :href="route('quote', ['prestation' => $service->slug]).'#devis'" :aria-label="'Demander un devis : '.$service->name">Demander un devis</x-ui.button>
                    <x-ui.button :href="route('services.show', $service->slug)" variant="outline" :aria-label="'En savoir plus : '.$service->name">En savoir plus</x-ui.button>
                </div>
            </div>
        </article>
    @empty
        <p class="shell py-20 text-lg">Nos prestations seront bientôt présentées ici. <a href="{{ route('quote') }}" class="font-bold text-brand-dark underline">Contactez-nous</a> pour parler de votre projet.</p>
    @endforelse
    <x-public.call-to-action/>
</x-layouts.public>
