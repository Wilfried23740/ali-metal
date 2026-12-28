@props(['name' => config('app.name'), 'logo' => null])

@php
    $links = [
        'prestations' => 'Prestations',
        'realisations' => 'Réalisations',
        'a-propos' => 'À propos',
        'contact' => 'Contact',
    ];
@endphp

<header x-data="{ open: false }" @keydown.escape.window="if (open) { open = false; $refs.toggle.focus() }" class="sticky top-0 z-40 border-b border-line bg-white text-coal">
    <div class="shell flex min-h-18 items-center justify-between gap-6">
        <a href="{{ url('/') }}" class="py-3" aria-label="{{ $name }}, accueil"><x-ui.logo :$name :image="$logo"/></a>

        <nav aria-label="Navigation principale" class="hidden items-center gap-8 lg:flex">
            @foreach ($links as $path => $label)
                <a href="{{ url($path) }}" @if (request()->is($path, "$path/*")) aria-current="page" @endif
                   class="border-b-2 border-transparent py-2 font-semibold transition-colors hover:border-steel aria-[current=page]:border-copper">{{ $label }}</a>
            @endforeach
            <x-ui.button :href="url('contact')" size="sm">Demander un devis</x-ui.button>
        </nav>

        <button type="button" x-ref="toggle" @click="open = ! open" :aria-expanded="open" aria-expanded="false" aria-controls="menu-mobile"
                class="-mr-2 inline-flex min-h-12 items-center gap-3 px-2 font-bold lg:hidden">
            <span x-text="open ? 'Fermer' : 'Menu'">Menu</span>
            <svg viewBox="0 0 24 24" class="size-6" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path x-show="! open" d="M3 7h18M3 17h18"/>
                <path x-show="open" x-cloak d="M5 5l14 14M19 5L5 19"/>
            </svg>
        </button>
    </div>

    <nav id="menu-mobile" x-show="open" x-cloak x-transition.opacity.duration.150ms aria-label="Navigation mobile" class="h-[calc(100dvh-4.5rem)] overflow-y-auto border-t border-line lg:hidden">
        <div class="shell pb-6">
            @foreach ($links as $path => $label)
                <a href="{{ url($path) }}" @if (request()->is($path, "$path/*")) aria-current="page" @endif
                   class="flex min-h-14 items-center border-b border-line text-xl font-bold aria-[current=page]:text-copper-dark">{{ $label }}</a>
            @endforeach
            <x-ui.button :href="url('contact')" class="mt-6 w-full">Demander un devis</x-ui.button>
        </div>
    </nav>
</header>
