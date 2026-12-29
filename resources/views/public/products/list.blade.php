@php($items = $list->items())

<x-layouts.public title="Ma liste" noindex>
    <x-public.page-header title="Ma liste" motif="aluminium">Vérifiez vos quantités, puis envoyez la liste à la boutique. Nous vous confirmons le prix et la disponibilité.</x-public.page-header>

    <div class="shell py-10 md:py-16">
        @if (session('quote_sent'))
            <x-ui.alert tabindex="-1" x-data x-init="setTimeout(() => $el.focus({ preventScroll: true }), 150)">
                <h2 class="text-xl font-extrabold">Votre liste est envoyée</h2>
                <p class="mt-2">Nous vérifions les prix et la disponibilité, puis nous vous rappelons.@if (is_string(session('quote_sent'))) Référence à conserver{{ "\u{00A0}" }}: <strong class="whitespace-nowrap">{{ session('quote_sent') }}</strong>@endif</p>
            </x-ui.alert>
            <x-ui.button :href="route('products.index')" variant="outline" class="mt-6">Revenir aux matériaux</x-ui.button>
        @elseif ($items->isEmpty())
            <h2 class="text-2xl font-extrabold">Votre liste est vide</h2>
            <ol class="mt-6 grid gap-6 md:grid-cols-3 md:gap-8">
                @foreach (['Choisissez vos articles' => 'Parcourez le catalogue et indiquez vos quantités.', 'Envoyez votre liste' => 'Nous vérifions les prix et la disponibilité, puis nous vous rappelons.', 'Passez en boutique' => 'Vous réglez et récupérez vos articles sur place.'] as $title => $text)
                    <li class="border-t-2 border-brand pt-4"><strong class="text-lg font-extrabold">{{ $title }}</strong><p class="mt-1 leading-relaxed text-steel-dark">{{ $text }}</p></li>
                @endforeach
            </ol>
            <x-ui.button :href="route('products.index')" class="mt-8">Voir les matériaux</x-ui.button>
        @else
            <div class="grid gap-12 lg:grid-cols-[1.5fr_1fr] lg:gap-16">
                <section aria-labelledby="articles">
                    <h2 id="articles" class="text-2xl font-extrabold">{{ trans_choice('{1} Un article|[2,*] :count articles', $items->count()) }}</h2>
                    @error('quantities.*')<x-ui.alert tone="danger" class="mt-4">Une quantité n'est pas valide. Indiquez un nombre entre 0 et {{ \App\Services\MaterialList::MAX_QUANTITY }}.</x-ui.alert>@enderror
                    <form method="post" action="{{ route('list.update') }}" id="quantites" x-data>@csrf @method('patch')</form>
                    <ul class="mt-5 divide-y divide-line border-y border-line">
                        @foreach ($items as ['product' => $product, 'quantity' => $quantity, 'total' => $total])
                            <li class="grid grid-cols-[1fr_auto] gap-x-4 gap-y-3 py-5 sm:grid-cols-[1fr_8rem_8rem]">
                                <div class="col-span-2 sm:col-span-1">
                                    <a href="{{ route('products.show', $product->slug) }}" class="text-lg font-extrabold hover:underline">{{ $product->name }}</a>
                                    <x-public.price :$product class="mt-1"/>
                                </div>
                                <div>
                                    <label class="block text-sm text-steel-dark" for="q-{{ $product->id }}">Quantité ({{ $product->unit->label() }})</label>
                                    {{-- Enregistré dès la saisie ; le bouton sert sans JavaScript. --}}
                                    <input form="quantites" type="number" id="q-{{ $product->id }}" name="quantities[{{ $product->id }}]" value="{{ $quantity }}" min="0" max="{{ \App\Services\MaterialList::MAX_QUANTITY }}" step="{{ $product->unit->isDivisible() ? '0.01' : '1' }}" inputmode="decimal" required class="control mt-1 max-w-32" x-data @change="$el.form.requestSubmit()">
                                </div>
                                <div class="text-right">
                                    <p class="font-extrabold sm:pt-1">{{ $total === null ? 'À confirmer' : \App\Support\Money::format($total) }}</p>
                                    <form method="post" action="{{ route('list.remove', $product->slug) }}">@csrf @method('delete')
                                        <button type="submit" class="min-h-11 text-sm font-semibold underline hover:text-danger" aria-label="Retirer {{ $product->name }}">Retirer</button>
                                    </form>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                    <noscript><button type="submit" form="quantites" class="mt-4 min-h-11 font-bold underline">Recalculer</button></noscript>
                    <div class="mt-5 flex items-baseline justify-between gap-4 text-xl">
                        <p class="font-bold">Total indicatif</p>
                        <p class="text-right text-2xl font-extrabold">{{ $list->total() ? \App\Support\Money::format($list->total()) : 'À confirmer' }}</p>
                    </div>
                    @if ($list->isPartial())<p class="mt-2 text-right text-steel-dark">Certains prix restent à préciser : le montant final sera différent.</p>@endif
                    <x-public.price-notice class="mt-6"/>
                    <p class="mt-4"><a href="{{ route('products.index') }}" class="inline-flex min-h-11 items-center font-bold text-brand-dark underline">Ajouter d'autres articles</a></p>
                </section>

                <section id="envoyer" class="scroll-mt-24 self-start border border-line bg-white p-5 md:p-8">
                    <h2 class="text-2xl font-extrabold">Envoyer ma liste</h2>
                    @if ($whatsappList)
                        <x-ui.button :href="$whatsappList" variant="dark" target="_blank" rel="noopener" class="mt-5 w-full">Envoyer par WhatsApp</x-ui.button>
                        <p class="mt-5 font-semibold text-steel-dark">Ou demandez à être rappelé :</p>
                    @endif
                    @if ($errors->hasAny(['form', 'full_name', 'phone', 'email', 'city', 'description']))
                        <x-ui.alert tone="danger" class="mt-5" tabindex="-1" x-data x-init="setTimeout(() => $el.focus({ preventScroll: true }), 150)">{{ $errors->first('form') ?: 'Certaines informations sont à corriger ci-dessous.' }}</x-ui.alert>
                    @endif
                    <form method="post" action="{{ route('list.send') }}" class="mt-5 grid gap-5" x-data="{ sending: false }" @submit="sending = true" @pageshow.window="sending = false">
                        @csrf
                        <input type="hidden" name="started_at" value="{{ $startedAt }}">
                        <div class="hidden" aria-hidden="true"><label>Ne pas remplir <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
                        <x-ui.field name="full_name" label="Nom complet" autocomplete="name" maxlength="120"/>
                        <x-ui.field name="phone" label="Téléphone" type="tel" autocomplete="tel" maxlength="30"/>
                        <x-ui.field name="city" label="Ville" autocomplete="address-level2" maxlength="120"/>
                        <x-ui.field name="email" label="Email" type="email" optional autocomplete="email" maxlength="190"/>
                        <x-ui.field name="description" label="Message" type="textarea" rows="3" optional hint="Dimensions du verre, couleur, livraison souhaitée." maxlength="2000"/>
                        <p class="text-sm text-steel-dark">Vos informations servent uniquement à traiter votre demande. <a href="{{ route('legal') }}" class="underline">En savoir plus</a></p>
                        <x-ui.button type="submit" ::disabled="sending"><span x-text="sending ? 'Envoi en cours' : 'Envoyer ma liste'">Envoyer ma liste</span></x-ui.button>
                    </form>
                </section>
            </div>
        @endif
    </div>
</x-layouts.public>
