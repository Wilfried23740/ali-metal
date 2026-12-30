<x-layouts.public title="Mentions légales" noindex>
    <x-public.page-header title="Mentions légales"/>
    <div class="shell space-y-10 py-14 *:max-w-3xl leading-relaxed [&_h2]:mb-3 [&_h2]:text-2xl [&_h2]:font-extrabold">
        <section>
            <h2>Éditeur du site</h2>
            @if ($company['legal_notice'])
                <div class="whitespace-pre-line">{{ $company['legal_notice'] }}</div>
            @else
                <p>Site de {{ $company['name'] }}. Les informations légales complètes seront publiées prochainement.</p>
            @endif
        </section>
        <section>
            <h2>Données personnelles</h2>
            <p>Les informations saisies dans le formulaire de devis ou envoyées avec « Ma liste » servent uniquement à étudier votre demande et à vous répondre. Elles ne sont pas publiées. Pour les consulter, les corriger ou les faire supprimer, contactez-nous depuis la <a href="{{ route('quote') }}" class="font-bold text-brand-dark underline">page Demander un devis</a>.</p>
        </section>
        <section>
            <h2>Cookies</h2>
            <p>Le site utilise seulement les cookies nécessaires à son fonctionnement et à la sécurité des formulaires. « Ma liste » est conservée 30 jours dans votre navigateur.</p>
        </section>
        @if ($hasIllustrations)
        <section>
            <h2>Images</h2>
            <p>Certaines images du site sont des illustrations, en attendant les photos des ouvrages réalisés par {{ $company['name'] }}.</p>
        </section>
        @endif
    </div>
</x-layouts.public>
