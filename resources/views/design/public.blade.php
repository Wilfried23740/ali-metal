@php
    $services = [
        ['Menuiserie aluminium', 'Fenêtres, portes, baies vitrées et cloisons fabriquées sur mesure.', 'window', 'prestation-aluminium', 'Fenêtre et porte-fenêtre coulissantes en aluminium anthracite'],
        ['Menuiserie métallique', 'Portes de sécurité, fenêtres et grilles de protection.', 'door', 'prestation-metallique', 'Porte de sécurité en acier et fenêtre protégée par une grille'],
        ['Vitrerie et façades vitrées', 'Vitrines, façades et cloisons vitrées pour commerces et bâtiments.', 'facade', 'prestation-vitrerie', 'Vitrines et double porte vitrée d\'un commerce'],
        ['Ferronnerie', 'Portails, garde-corps, rampes et ouvrages décoratifs.', 'gate', 'realisation-garde-corps', 'Escalier équipé d\'une rampe en acier noir'],
        ['Soudure et fabrication', 'Structures, assemblages et réparations métalliques.', 'beam'],
    ];
    $colors = ['bg-ink' => 'Noir #101113', 'bg-coal' => 'Anthracite #17191C', 'bg-steel' => 'Gris métallique #777D84', 'bg-paper' => 'Blanc cassé #F7F7F5', 'bg-alu' => 'Aluminium #E6E9EB', 'bg-glass' => 'Verre #DCE9EF', 'bg-glass-dark' => 'Verre foncé #2B586B', 'bg-copper' => 'Cuivre #D97736', 'bg-copper-dark' => 'Cuivre foncé #97460F'];
    $company = [
        'description' => 'Conception, fabrication et installation d\'ouvrages en aluminium, métal et verre.',
        'services' => collect($services)->mapWithKeys(fn ($s) => [$s[0] => '#prestations'])->all(),
        'city' => 'Yaoundé',
        'area' => 'tout le Cameroun',
    ];
@endphp

<x-layouts.public title="Planche de style" noindex :$company whatsapp="#whatsapp">
    <x-public.hero title="L'expertise du métal, la précision du savoir-faire." src="/_design/photo/couverture" alt="Baie vitrée coulissante en aluminium anthracite ouverte sur la terrasse d'une villa" demo>
        Fenêtres, portails, façades et structures sur mesure, à Yaoundé et partout au Cameroun.
        <x-slot:actions>
            <x-ui.button href="#devis">Demander un devis</x-ui.button>
            <x-ui.button href="#realisations" variant="outline">Découvrir nos réalisations</x-ui.button>
        </x-slot:actions>
    </x-public.hero>

    <section id="prestations" class="shell scroll-mt-20 py-16 md:py-24">
        <x-public.heading title="Prestations">Photos d'illustration. Un dessin prend la place d'une photo manquante.</x-public.heading>
        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-6">
            @foreach ($services as $service)
                @php([$name, $summary, $drawing, $photo, $alt] = array_pad($service, 5, null))
                <x-public.service-card :src="$photo ? '/_design/photo/'.$photo : null" :alt="$alt ?? ''" :demo="(bool) $photo" :$name :$summary :$drawing href="#prestations" :class="$loop->index < 2 ? 'lg:col-span-3' : 'lg:col-span-2'"/>
            @endforeach
        </div>
    </section>

    <section id="realisations" class="scroll-mt-20 bg-white py-16 md:py-24">
        <div class="shell">
            <x-public.heading title="Réalisations">Exemples de mise en page, sans rapport avec de vrais chantiers.</x-public.heading>
            <div class="mt-10 grid gap-8 md:grid-cols-3">
                <x-public.project-card title="Portail coulissant et portillon" category="Ferronnerie" href="#realisations" src="/_design/photo/realisation-portail" alt="Portail coulissant gris anthracite à lames horizontales, avec portillon assorti" demo/>
                <x-public.project-card title="Cloison vitrée de bureau" category="Vitrerie et façades vitrées" href="#realisations" src="/_design/photo/realisation-cloison" alt="Bureau séparé par une cloison vitrée à profilés noirs" demo/>
                <x-public.project-card title="Garde-corps d'escalier" category="Ferronnerie" href="#realisations" src="/_design/photo/realisation-garde-corps" alt="Escalier équipé d'une rampe en acier noir" demo/>
            </div>
        </div>
    </section>

    <section class="bg-glass">
        <div class="shell flex flex-col gap-6 py-12 md:flex-row md:items-center md:justify-between md:py-16">
            <p class="max-w-2xl text-2xl font-extrabold leading-snug tracking-tight md:text-3xl">Vous avez un projet de fabrication ou d'installation ? Parlons-en.</p>
            <x-ui.button href="#devis" variant="dark" class="shrink-0">Décrire mon projet</x-ui.button>
        </div>
    </section>

    <section id="materiaux" class="shell scroll-mt-20 py-16 md:py-24">
        <x-public.heading title="Matériaux">Projection d'un futur catalogue : produits fictifs, sans prix ni stock réels.</x-public.heading>
        <ul class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ([
                ['Profilé dormant', 'Aluminium laqué, à la barre', 'M90 60h220v30H220v120h90v30H90v-30h90V90H90z M196 106h8v88h-8z'],
                ['Tube rectangulaire', 'Aluminium brut, coupe sur mesure', 'M80 90h240v120H80z M98 108h204v84H98z'],
                ['Cornière égale', 'Acier, à la barre', 'M110 50h26v164h164v26H110z'],
            ] as [$name, $spec, $path])
                <li class="flex flex-col border border-line bg-white">
                    <div class="aspect-[4/3] bg-alu">
                        <svg viewBox="0 0 400 300" class="size-full p-6 text-steel-dark" fill="currentColor" fill-opacity=".18" fill-rule="evenodd" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="{{ $path }}"/></svg>
                    </div>
                    <div class="flex flex-1 flex-col p-6">
                        <h3 class="text-lg font-extrabold">{{ $name }}</h3>
                        <p class="mt-1 text-steel-dark">{{ $spec }}</p>
                        <p class="mt-4 flex flex-wrap items-center justify-between gap-2"><span class="text-lg font-extrabold">Prix sur demande</span><x-ui.badge tone="info">Sur commande</x-ui.badge></p>
                        <x-ui.button href="#devis" size="sm" class="mt-5 w-full" aria-label="Commander : {{ $name }}">Commander</x-ui.button>
                    </div>
                </li>
            @endforeach
        </ul>
    </section>

    <section class="shell py-16 md:py-24">
        <x-public.heading title="Couleurs et boutons"/>
        <ul class="mt-10 grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-5">
            @foreach ($colors as $class => $label)
                <li class="text-sm font-semibold"><span class="{{ $class }} mb-2 block h-20 border border-line"></span>{{ $label }}</li>
            @endforeach
        </ul>
        <div class="mt-10 flex flex-wrap gap-3">
            <x-ui.button>Action principale</x-ui.button>
            <x-ui.button variant="dark">Action sombre</x-ui.button>
            <x-ui.button variant="outline">Action secondaire</x-ui.button>
            <x-ui.button variant="danger">Supprimer</x-ui.button>
            <x-ui.button disabled>Indisponible</x-ui.button>
        </div>
    </section>

    <section id="devis" class="scroll-mt-20 bg-white py-16 md:py-24">
        <div class="shell">
            <x-public.heading title="Formulaire">Ce formulaire est une maquette : rien n'est envoyé.</x-public.heading>
            <form class="mt-10 grid max-w-3xl gap-6 md:grid-cols-2" @submit.prevent x-data>
                <x-ui.field name="full_name" label="Nom complet" autocomplete="name"/>
                <x-ui.field name="phone" label="Téléphone" type="tel" autocomplete="tel"/>
                <x-ui.field name="email" label="Email" type="email" optional autocomplete="email"/>
                <x-ui.field name="service" label="Type de prestation" :options="collect($services)->pluck(0, 0)"/>
                <div class="md:col-span-2"><x-ui.field name="description" label="Votre projet" type="textarea" hint="Dimensions, matériaux, délai souhaité."/></div>
                <div><x-ui.button type="submit">Envoyer la demande</x-ui.button></div>
            </form>
        </div>
    </section>
</x-layouts.public>
