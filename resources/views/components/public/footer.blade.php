{{-- Une coordonnée absente n'est jamais affichée. --}}
@props(['name' => config('app.name'), 'logo' => null, 'description' => null, 'services' => null, 'phone' => null, 'email' => null, 'address' => null, 'city' => null, 'area' => null, 'socials' => [], 'shop' => false])

<footer class="on-dark bg-ink text-steel-light">
    <div class="shell grid gap-10 py-16 sm:grid-cols-2 lg:grid-cols-[2fr_1fr_1.3fr_1.3fr]">
        <div>
            <x-ui.logo :$name :image="$logo" light class="h-28"/>
            @if ($description)
                <p class="mt-4 max-w-sm leading-relaxed">{{ $description }}</p>
            @endif
            @if ($socials)
                <ul class="mt-4 flex flex-wrap gap-x-5">
                    @foreach ($socials as $label => $url)
                        <li><a href="{{ $url }}" rel="noopener" class="inline-flex min-h-11 items-center underline hover:text-paper">{{ $label }}</a></li>
                    @endforeach
                </ul>
            @endif
        </div>

        <nav aria-label="Pied de page">
            <h2 class="font-bold text-paper">Le site</h2>
            <ul class="mt-3">
                @foreach (array_filter(['prestations' => 'Prestations', 'materiaux' => $shop ? 'Matériaux' : null, 'realisations' => 'Réalisations', 'a-propos' => 'À propos', 'demander-un-devis' => 'Demander un devis', 'mentions-legales' => 'Mentions légales']) as $path => $label)
                    <li><a href="{{ url($path) }}" class="inline-flex min-h-11 items-center hover:text-paper hover:underline">{{ $label }}</a></li>
                @endforeach
            </ul>
        </nav>

        @if ($services?->isNotEmpty())
            <nav aria-label="Prestations">
                <h2 class="font-bold text-paper">Prestations</h2>
                <ul class="mt-3">
                    @foreach ($services as $service)
                        <li><a href="{{ route('services.show', $service->slug) }}" class="inline-flex min-h-11 items-center hover:text-paper hover:underline">{{ $service->name }}</a></li>
                    @endforeach
                </ul>
            </nav>
        @endif

        @if ($phone || $email || $address || $city || $area)
            <div>
                <h2 class="font-bold text-paper">Nous trouver</h2>
                <address class="mt-3 space-y-3 not-italic leading-relaxed">
                    @if ($address || $city)<p>{{ collect([$address, $city])->filter()->join(', ') }}</p>@endif
                    @if ($area)<p>Zone d'intervention : {{ $area }}</p>@endif
                    @if ($phone)<p><a href="tel:{{ preg_replace('/[^+\d]/', '', $phone) }}" class="hover:text-paper hover:underline">{{ $phone }}</a></p>@endif
                    @if ($email)<p><a href="mailto:{{ $email }}" class="break-all hover:text-paper hover:underline">{{ $email }}</a></p>@endif
                </address>
            </div>
        @endif
    </div>
    <div class="border-t border-coal-soft">
        <p class="shell py-6 text-sm">© {{ date('Y') }} {{ $name }}</p>
    </div>
</footer>
