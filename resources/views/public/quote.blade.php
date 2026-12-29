<x-layouts.public title="Demander un devis" description="Demandez un devis pour vos fenêtres, portes, portails, façades vitrées ou structures métalliques :lieu." :schema="[\App\Support\Seo::business($company)]">
    <x-public.page-header title="Demander un devis">Décrivez votre projet : plus les dimensions et les photos sont précises, plus notre réponse le sera.
        {{-- Sur mobile, les coordonnées sont sous le formulaire. --}}
        <x-slot:actions><x-ui.button href="#coordonnees" variant="outline" class="lg:hidden">Voir nos coordonnées</x-ui.button></x-slot:actions>
    </x-public.page-header>

    <div class="shell grid gap-8 py-10 md:py-16 lg:grid-cols-[1.7fr_1fr] lg:gap-10">
        <section id="devis" class="scroll-mt-24 border border-line bg-white p-5 md:p-10">
            @if (session('quote_sent'))
                <x-ui.alert tabindex="-1" x-data x-init="setTimeout(() => $el.focus({ preventScroll: true }), 150)">
                    <h2 class="text-xl font-extrabold">Votre demande est envoyée</h2>
                    <p class="mt-2">Nous l'étudions et vous recontactons au numéro indiqué.@if (is_string(session('quote_sent'))) Référence à conserver : <strong class="whitespace-nowrap">{{ session('quote_sent') }}</strong>@endif</p>
                </x-ui.alert>
                <p class="mt-6"><a href="{{ route('quote') }}#devis" class="inline-flex min-h-11 items-center font-bold text-brand-dark underline">Envoyer une autre demande</a></p>
            @else
                <h2 class="text-2xl font-extrabold">Votre projet</h2>
                @if ($errors->any())
                    <x-ui.alert tone="danger" class="mt-5" tabindex="-1" x-data x-init="setTimeout(() => $el.focus({ preventScroll: true }), 150)">{{ $errors->first('form') ?: 'Certaines informations sont à corriger ci-dessous.' }}@if (old('full_name') && ! $errors->has('form')) Si vous aviez joint un fichier, sélectionnez-le à nouveau.@endif</x-ui.alert>
                @endif

                <form method="post" action="{{ route('quote.store') }}" enctype="multipart/form-data" class="mt-6 grid gap-6 md:grid-cols-2" x-data="{ sending: false }" @submit="sending = true" @pageshow.window="sending = false">
                    @csrf
                    <input type="hidden" name="started_at" value="{{ $startedAt }}">
                    <div class="hidden" aria-hidden="true"><label>Ne pas remplir <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

                    <x-ui.field name="full_name" label="Nom complet" autocomplete="name" maxlength="120"/>
                    <x-ui.field name="phone" label="Téléphone" type="tel" autocomplete="tel" maxlength="30"/>
                    <x-ui.field name="email" label="Email" type="email" optional autocomplete="email" maxlength="190"/>
                    <x-ui.field name="city" label="Ville du projet" autocomplete="address-level2" maxlength="120"/>
                    <div class="md:col-span-2"><x-ui.field name="service_id" label="Type de prestation" :options="$services->pluck('name', 'id')" :value="$selected"/></div>
                    <div class="md:col-span-2"><x-ui.field name="description" label="Description du projet" type="textarea" hint="Type d'ouvrage, dimensions, matériau, délai souhaité." minlength="10" maxlength="5000"/></div>
                    <div class="md:col-span-2"><x-ui.field name="attachment" label="Photo ou document" type="file" optional hint="JPG, PNG, WebP ou PDF, 5 Mo maximum." accept=".jpg,.jpeg,.png,.webp,.pdf"/></div>
                    <div class="md:col-span-2">
                        <p class="mb-5 text-sm text-steel-dark">Vos informations servent uniquement à traiter votre demande. <a href="{{ route('legal') }}" class="underline">En savoir plus</a></p>
                        <x-ui.button type="submit" class="w-full sm:w-auto" ::disabled="sending"><span x-text="sending ? 'Envoi en cours' : 'Envoyer la demande'">Envoyer la demande</span></x-ui.button>
                    </div>
                </form>
            @endif
        </section>

        <aside id="coordonnees" class="on-dark scroll-mt-24 self-start bg-coal p-6 text-paper md:p-8 lg:sticky lg:top-28">
            <h2 class="text-2xl font-extrabold">Nos coordonnées</h2>
            <dl class="mt-5 space-y-5 [&_dt]:text-sm [&_dt]:text-steel-light [&_dd]:text-lg [&_dd]:font-bold">
                @if ($company['phone'])<div><dt>Téléphone</dt><dd><a href="tel:{{ preg_replace('/[^+\d]/', '', $company['phone']) }}" class="inline-flex min-h-11 items-center underline">{{ $company['phone'] }}</a></dd></div>@endif
                @if ($whatsapp)<div><dt>WhatsApp</dt><dd><a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="inline-flex min-h-11 items-center underline">{{ $company['whatsapp'] }}</a></dd></div>@endif
                @if ($company['email'])<div><dt>Email</dt><dd><a href="mailto:{{ $company['email'] }}" class="inline-flex min-h-11 items-center break-all underline">{{ $company['email'] }}</a></dd></div>@endif
                @if ($company['address'] || $company['city'])<div><dt>Localisation</dt><dd>{{ collect([$company['address'], $company['city'], 'Cameroun'])->filter()->join(', ') }}</dd></div>@endif
                @if ($company['area'])<div><dt>Zone d'intervention</dt><dd>{{ $company['area'] }}</dd></div>@endif
            </dl>
            <h2 class="mt-8 border-t border-coal-soft pt-7 text-xl font-extrabold">Après votre demande</h2>
            <ol class="steps mt-5 gap-5!">
                @foreach (['Nous étudions votre projet.', 'Nous vous rappelons pour préciser les dimensions et les matériaux.', 'Vous recevez une proposition chiffrée.'] as $step)
                    <li class="is-on leading-relaxed">{{ $step }}</li>
                @endforeach
            </ol>
        </aside>
    </div>
</x-layouts.public>
