@php
    $colors = ['bg-ink' => 'Noir #101113', 'bg-coal' => 'Anthracite #17191C', 'bg-steel' => 'Gris métallique #777D84', 'bg-paper' => 'Blanc cassé #F7F7F5', 'bg-alu' => 'Aluminium #E6E9EB', 'bg-glass' => 'Verre #DCE9EF', 'bg-glass-dark' => 'Verre foncé #2B586B', 'bg-copper' => 'Cuivre #D97736', 'bg-copper-dark' => 'Cuivre foncé #97460F'];
@endphp

<x-layouts.public title="Planche de style" noindex>
    <x-public.page-header title="Planche de style">Composants du site. Page visible en développement seulement.</x-public.page-header>

    <section class="shell pt-16 md:pt-24">
        <x-public.heading title="Dessins">Ils remplacent une photo manquante.</x-public.heading>
        <div class="mt-10 grid grid-cols-2 gap-4 md:grid-cols-5">
            @foreach (['window', 'door', 'facade', 'gate', 'beam'] as $drawing)
                <x-public.media :$drawing class="aspect-[4/3]"/>
            @endforeach
        </div>
    </section>

    <section id="materiaux" class="shell pt-16 md:pt-24">
        <x-public.heading title="Dessins des matériaux"/>
        <div class="mt-10 grid grid-cols-2 gap-4 md:grid-cols-4 lg:grid-cols-6">
            @foreach (['profile', 'stile', 'rail', 'tube', 'angle', 'glass', 'mirror', 'roller', 'hinge', 'lock', 'handle', 'seal', 'cartridge', 'screw'] as $type)
                <div class="aspect-[4/3] bg-alu"><x-public.product-drawing :$type class="size-full p-4"/></div>
            @endforeach
        </div>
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
                <x-ui.field name="service" label="Type de prestation" :options="['Exemple' => 'Exemple']"/>
                <div class="md:col-span-2"><x-ui.field name="description" label="Votre projet" type="textarea" hint="Dimensions, matériaux, délai souhaité."/></div>
                <div><x-ui.button type="submit">Envoyer la demande</x-ui.button></div>
            </form>
        </div>
    </section>
</x-layouts.public>
