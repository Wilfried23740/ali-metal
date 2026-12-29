{{-- Le dessin se trace au défilement, puis la photo le recouvre. Sans JavaScript, la photo seule s'affiche. --}}
<section class="plan bg-sand" data-plan>
    <div class="plan-pin shell">
        <div>
            <x-public.heading title="Du plan à l'ouvrage"/>
            <ol class="plan-steps">
                @foreach (['Vos mesures' => 'Tout part du lieu et de ses dimensions.', 'Le dessin' => "L'ouvrage est défini avec vous, pièce par pièce.", 'La pose' => "Le portail prend sa place, tel qu'il a été dessiné."] as $title => $text)
                    <li class="is-on"><strong class="text-lg font-extrabold">{{ $title }}</strong><p class="leading-relaxed text-steel-dark">{{ $text }}</p></li>
                @endforeach
            </ol>
        </div>
        <div class="plan-stage">
            <x-public.gate-plan/>
            <div class="plan-photo">
                <img src="{{ asset('images/plan-portail.webp') }}" srcset="{{ asset('images/plan-portail-640.webp') }} 640w, {{ asset('images/plan-portail.webp') }} 1152w" sizes="(min-width: 64rem) 50rem, 100vw" width="1152" height="864" alt="Portail coulissant et portillon à lames" loading="lazy" decoding="async">
            </div>
            <div class="plan-edge" aria-hidden="true"></div>
        </div>
    </div>
</section>
