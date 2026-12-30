<x-layouts.admin title="Paramètres">
    <p class="mb-6 text-steel-dark">Un champ vide n'est pas affiché sur le site.</p>
    <x-admin.form :action="route('admin.settings.update')" method="put" files class="max-w-4xl">
        <x-admin.panel title="Entreprise">
            <x-ui.field name="name" label="Nom de l'entreprise" :value="$company['name']" maxlength="80"/>
            <x-ui.field name="slogan" label="Slogan" :value="$company['slogan']" optional maxlength="120" hint="Grand titre de l'accueil."/>
            <x-ui.field name="description" label="Description courte" type="textarea" rows="3" :value="$company['description']" optional maxlength="300" hint="Accueil, pied de page et Google."/>
            <x-ui.field name="about" label="Présentation" type="textarea" rows="7" :value="$company['about']" optional maxlength="10000" hint="Texte de la page À propos."/>
        </x-admin.panel>
        <x-admin.panel title="Coordonnées">
            <div class="grid gap-5 sm:grid-cols-2">
                <x-ui.field name="phone" label="Téléphone" type="tel" :value="$company['phone']" optional maxlength="30"/>
                <x-ui.field name="whatsapp" label="WhatsApp" type="tel" :value="$company['whatsapp']" optional maxlength="30" hint="Fait apparaître les boutons WhatsApp."/>
                <x-ui.field name="email" label="Email" type="email" :value="$company['email']" optional maxlength="190"/>
                <x-ui.field name="address" label="Adresse" :value="$company['address']" optional maxlength="200"/>
                <x-ui.field name="city" label="Ville" :value="$company['city']" optional maxlength="120"/>
                <x-ui.field name="area" label="Zone d'intervention" :value="$company['area']" optional maxlength="200"/>
            </div>
        </x-admin.panel>
        <x-admin.panel title="Alertes" hint="Un email à chaque demande de devis et à chaque « Ma liste ».">
            <x-ui.field name="alert_email" label="Email d'alerte" type="email" :value="$company['alert_email']" optional maxlength="190" hint="Jamais affiché sur le site. Vide, l'email ci-dessus est utilisé."/>
        </x-admin.panel>
        <x-admin.panel title="Réseaux sociaux" hint="Adresse complète de la page, avec https://">
            <div class="grid gap-5 sm:grid-cols-2">
                @foreach (\App\Http\Requests\Admin\SettingsRequest::SOCIALS as $key => $label)<x-ui.field :name="$key" :$label type="url" :value="$company[$key]" optional maxlength="255"/>@endforeach
            </div>
        </x-admin.panel>
        <x-admin.panel title="Logo">
            <x-admin.image-field name="logo_file" remove="remove_logo" label="Logo" :picture="\App\Support\Picture::from($company['logo'])" hint="PNG à fond transparent conseillé, 100 pixels de large minimum. Il doit rester lisible sur fond blanc et sur fond noir."/>
        </x-admin.panel>
        <x-admin.panel title="Photo de l'accueil">
            <x-admin.image-field name="hero_file" remove="remove_hero" label="Photo" :picture="\App\Support\Picture::from($company['hero_image'])" :demo="(bool) $company['hero_image_is_demo']" hint="Format paysage, 1920 pixels de large conseillés, 1200 minimum. 10 Mo maximum."/>
            <x-ui.field name="hero_image_alt" label="Description de la photo" :value="$company['hero_image_alt']" optional maxlength="200"/>
        </x-admin.panel>
        <x-admin.panel title="Bas de page et mentions légales">
            <x-ui.field name="footer_text" label="Texte du pied de page" type="textarea" rows="2" :value="$company['footer_text']" optional maxlength="300" hint="Vide, la description courte est utilisée."/>
            <x-ui.field name="legal_notice" label="Mentions légales" type="textarea" rows="7" :value="$company['legal_notice']" optional maxlength="10000" hint="Forme juridique, siège, immatriculation, responsable du site, hébergeur."/>
        </x-admin.panel>
    </x-admin.form>
    <x-admin.panel id="alertes" title="Essayer les alertes" class="mt-10 max-w-4xl scroll-mt-6">
        @if (! $mailReady)
            <p>L'envoi d'emails n'est pas encore activé sur ce serveur. Les demandes restent visibles dans « Demandes ».</p>
        @elseif (! $alertRecipient)
            <p>Enregistrez d'abord un email d'alerte ci-dessus : sans adresse, aucune alerte n'est envoyée.</p>
        @else
            <form method="post" action="{{ route('admin.settings.test-alert') }}" class="space-y-4">
                @csrf
                <p>Les alertes sont envoyées à <strong class="break-all">{{ $alertRecipient }}</strong>.</p>
                <x-ui.button type="submit" size="sm" variant="outline">Envoyer un email d'essai</x-ui.button>
            </form>
        @endif
    </x-admin.panel>
    @if ($hasDemo)
        <x-admin.panel id="exemples" title="Contenus d'exemple" hint="Retire les réalisations, articles et images marqués comme exemples. Vos contenus réels sont conservés. L'animation « Du plan à l'ouvrage » de l'accueil garde son image d'illustration." class="mt-10 max-w-4xl scroll-mt-6">
            <x-admin.delete :action="route('admin.settings.remove-demo')" title="Supprimer tous les exemples ?" label="Supprimer les exemples">Les articles et réalisations encore marqués « Exemple » disparaîtront, même si vous les avez modifiés.</x-admin.delete>
        </x-admin.panel>
    @endif
</x-layouts.admin>
