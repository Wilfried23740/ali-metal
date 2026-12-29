{{-- $newQuotes vient de AdminLayoutComposer. $back : [url, libellé] de la page parente. --}}
@props(['title', 'back' => null])

@php
    $links = ['admin' => 'Tableau de bord', 'admin/demandes' => 'Demandes', 'admin/realisations' => 'Réalisations', 'admin/prestations' => 'Prestations', 'admin/articles' => 'Articles et prix', 'admin/parametres' => 'Paramètres', 'admin/compte' => 'Mon compte'];
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title }} | Administration</title>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    @fonts
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="min-h-dvh bg-paper font-sans text-coal antialiased lg:grid lg:grid-cols-[15rem_1fr]">
    <a href="#contenu" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:bg-white focus:p-4 focus:font-bold">Aller au contenu</a>
    <header x-data="{ open: false }" class="border-b border-line bg-white lg:border-b-0 lg:border-r">
        <div class="flex min-h-16 items-center justify-between px-5">
            <x-ui.logo class="my-2 h-16 lg:h-24"/>
            <button type="button" @click="open = ! open" :aria-expanded="open" aria-expanded="false" aria-controls="menu-admin" class="min-h-11 px-2 font-bold lg:hidden" x-text="open ? 'Fermer' : 'Menu'">Menu</button>
        </div>
        <nav id="menu-admin" aria-label="Administration" class="hidden px-3 pb-5 lg:block" :class="open && '!block'">
            @foreach ($links as $path => $label)
                <a href="{{ url($path) }}" @if (request()->is($path, ...($path === 'admin' ? [] : ["$path/*"]))) aria-current="page" @endif
                   class="flex min-h-11 items-center justify-between gap-2 rounded-sm px-3 font-semibold hover:bg-paper aria-[current=page]:bg-coal aria-[current=page]:text-paper">{{ $label }}
                    @if ($path === 'admin/demandes' && $newQuotes)<x-ui.badge tone="new">{{ $newQuotes }}<span class="sr-only"> à traiter</span></x-ui.badge>@endif</a>
            @endforeach
            <a href="{{ url('/') }}" class="mt-4 flex min-h-11 items-center px-3 text-steel-dark underline">Voir le site</a>
            <form method="post" action="{{ route('logout') }}">@csrf <button type="submit" class="flex min-h-11 items-center px-3 text-steel-dark underline">Se déconnecter</button></form>
        </nav>
    </header>
    <main id="contenu" tabindex="-1" class="min-w-0 p-5 outline-none md:p-8">
        @if ($back)<p><a href="{{ $back[0] }}" class="inline-flex min-h-11 items-center text-steel-dark underline">Retour : {{ $back[1] }}</a></p>@endif
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <h1 class="text-2xl font-extrabold">{{ $title }}</h1>
            {{ $actions ?? '' }}
        </div>
        @if (session('status'))<x-ui.alert class="mb-6">{{ session('status') }}</x-ui.alert>@endif
        @if (session('error'))<x-ui.alert tone="danger" class="mb-6">{{ session('error') }}</x-ui.alert>@endif
        {{ $slot }}
    </main>
</body>
</html>
