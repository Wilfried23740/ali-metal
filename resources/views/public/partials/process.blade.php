@php
    $steps = [
        'Prise de contact' => 'Vous nous décrivez votre projet par téléphone, WhatsApp ou formulaire.',
        'Étude du besoin' => 'Nous précisons les dimensions, les matériaux et les contraintes du lieu.',
        'Proposition et devis' => 'Vous recevez une proposition chiffrée, à ajuster avec nous si besoin.',
        'Fabrication' => "Votre ouvrage est fabriqué d'après les choix validés.",
        'Installation et livraison' => "Nous posons l'ouvrage, puis le vérifions avec vous.",
    ];
@endphp

<section class="on-dark bg-coal py-16 text-paper md:py-24">
    <div class="shell">
        <x-public.heading title="Comment se déroule votre projet"/>
        <ol class="mt-10 grid gap-x-6 gap-y-8 sm:grid-cols-2 lg:grid-cols-5">
            @foreach ($steps as $title => $text)
                <li class="border-t-2 border-copper pt-4">
                    <span class="text-3xl font-extrabold text-copper" aria-hidden="true">{{ $loop->iteration }}</span>
                    <h3 class="mt-2 text-lg font-extrabold">{{ $title }}</h3>
                    <p class="mt-2 leading-relaxed text-steel-light">{{ $text }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>
