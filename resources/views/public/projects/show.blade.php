@php
    $trail = ['Accueil' => route('home'), 'Réalisations' => route('projects.index'), $project->service->name => route('projects.index', ['categorie' => $project->service->slug])];
    $pictures = $project->images->filter(fn ($image) => $image->picture())->values();
    $cover = $pictures->first();
@endphp

<x-layouts.public :title="$project->seo_title ?: $project->title" :description="$project->seo_description ?: Str::limit(Str::squish($project->description), 155)" :noindex="$project->is_demo"
    :image="$project->is_demo || $cover?->is_demo ? null : $cover?->picture()" :schema="$project->is_demo ? [] : [\App\Support\Seo::breadcrumbs($trail + [$project->title => route('projects.show', $project->slug)])]">
    <x-public.page-header :title="$project->title" :$trail/>

    <article class="shell grid gap-10 py-12 md:py-16 lg:grid-cols-[1.8fr_1fr] lg:gap-14">
        <div x-data="gallery({{ $pictures->count() }})">
            @if ($pictures->isEmpty())
                <x-public.media :drawing="$project->service->drawing()" class="aspect-[4/3]"/>
            @else
                <ul class="grid grid-cols-2 gap-3 md:gap-4">
                    @foreach ($pictures as $image)
                        <li class="first:col-span-2">
                            {{-- Sans JavaScript, le lien ouvre simplement l'image. --}}
                            <a href="{{ $image->picture()->url() }}" @click.prevent="show({{ $loop->index }})" class="group block cursor-zoom-in" aria-label="Agrandir l'image {{ $loop->iteration }} sur {{ $pictures->count() }}">
                                <x-public.media :picture="$image->picture()" :alt="$image->alt ?: $project->title" :demo="$project->is_demo || $image->is_demo" :eager="$loop->first" sizes="(min-width: 64rem) 60vw, 100vw" class="aspect-[4/3]"/>
                            </a>
                        </li>
                    @endforeach
                </ul>

                <dialog x-ref="dialog" @click.self="$el.close()" @keydown.left.prevent="move(-1)" @keydown.right.prevent="move(1)" aria-label="Images en grand format"
                        class="on-dark m-0 h-dvh max-h-none w-screen max-w-none bg-ink/95 p-0 text-paper backdrop:bg-ink">
                    <div class="flex h-full flex-col">
                        <div class="flex items-center justify-between gap-4 px-4 py-2">
                            <p class="font-semibold" aria-live="polite"><span x-text="index + 1">1</span> sur {{ $pictures->count() }}</p>
                            <button type="button" @click="$refs.dialog.close()" class="min-h-12 px-3 font-bold">Fermer</button>
                        </div>
                        <div class="relative min-h-0 flex-1" @click.self="$refs.dialog.close()">
                            @foreach ($pictures as $image)
                                <figure x-show="index === {{ $loop->index }}" class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center gap-3 px-4">
                                    <img src="{{ $image->picture()->url() }}" alt="{{ $image->alt ?: $project->title }}" loading="lazy" class="min-h-0 max-w-full flex-initial object-contain">
                                    @if ($project->is_demo || $image->is_demo)<figcaption><x-ui.badge tone="demo">Illustration</x-ui.badge></figcaption>@endif
                                </figure>
                            @endforeach
                        </div>
                        <div class="flex min-h-18 justify-center gap-3 p-3">
                            @if ($pictures->count() > 1)
                                <x-ui.button variant="outline" @click="move(-1)">Précédente</x-ui.button>
                                <x-ui.button variant="outline" @click="move(1)">Suivante</x-ui.button>
                            @endif
                        </div>
                    </div>
                </dialog>
            @endif
        </div>

        <div class="lg:sticky lg:top-28 lg:self-start">
            <div class="whitespace-pre-line text-lg leading-relaxed">{{ $project->description }}</div>
            <dl class="mt-8 divide-y divide-line border-y border-line">
                @foreach (array_filter(['Catégorie' => $project->service->name, 'Lieu' => $project->location, 'Date' => $project->completed_on?->translatedFormat('F Y')]) as $label => $value)
                    <div class="flex justify-between gap-6 py-3"><dt class="text-steel-dark">{{ $label }}</dt><dd class="text-right font-bold">{{ $value }}</dd></div>
                @endforeach
            </dl>
            <x-ui.button :href="route('contact', ['prestation' => $project->service->slug]).'#devis'" class="mt-8 w-full">Demander un devis similaire</x-ui.button>
        </div>
    </article>

    @if ($similar->isNotEmpty())
        <section class="bg-white py-16 md:py-24">
            <div class="shell">
                <x-public.heading title="Réalisations similaires"/>
                <div class="mt-10 grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($similar as $other)
                        <x-public.project-card :project="$other"/>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layouts.public>
