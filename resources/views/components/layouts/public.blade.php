{{-- $company, $footerServices, $shop, $listCount et $whatsapp viennent de PublicLayoutComposer. --}}
@props(['title' => null, 'description' => null, 'noindex' => false, 'image' => null, 'canonical' => null, 'schema' => []])

@php
    $name = $company['name'] ?: config('app.name');
    $city = $company['city'];
    $pageTitle = $title ? "$title | $name" : "$name | Menuiserie aluminium, métal et verre ".($city ? "à $city" : 'au Cameroun');
    // « :lieu » suit la ville enregistrée dans les paramètres.
    $description = str_replace(':lieu', ($city ? "à $city et " : '').'partout au Cameroun', $description ?? $company['description'] ?? '');
    $canonical ??= url()->current();
    $logo = \App\Support\Picture::from($company['logo'])?->url();
    $socials = array_filter(['Facebook' => $company['facebook'], 'Instagram' => $company['instagram'], 'TikTok' => $company['tiktok'], 'LinkedIn' => $company['linkedin']]);
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle }}</title>
    @if ($description)
        <meta name="description" content="{{ $description }}">
        <meta property="og:description" content="{{ $description }}">
    @endif
    @if ($noindex)
        <meta name="robots" content="noindex">
    @else
        <link rel="canonical" href="{{ $canonical }}">
    @endif
    <meta property="og:type" content="website">
    <meta property="og:locale" content="fr_FR">
    <meta property="og:site_name" content="{{ $name }}">
    <meta property="og:title" content="{{ $title ?? $name }}">
    <meta property="og:url" content="{{ $canonical }}">
    @if ($image)
        <meta property="og:image" content="{{ $image->url() }}">
        <meta property="og:image:width" content="{{ $image->width }}">
        <meta property="og:image:height" content="{{ $image->height }}">
        <meta name="twitter:card" content="summary_large_image">
    @endif
    <meta name="theme-color" content="#ffffff">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    @fonts
    @vite(['resources/css/public.css', 'resources/js/public.js'])
    @foreach ($schema as $data)
        <x-public.json-ld :$data/>
    @endforeach
</head>
<body class="bg-paper font-sans text-coal antialiased">
    <a href="#contenu" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:bg-white focus:p-4 focus:font-bold">Aller au contenu</a>
    <x-public.header :$name :$logo :$shop :$listCount/>
    <main id="contenu" tabindex="-1" class="outline-none">{{ $slot }}</main>
    <x-public.footer :$name :$logo :description="$company['footer_text'] ?: $company['description']" :services="$footerServices" :phone="$company['phone']" :email="$company['email']"
        :address="$company['address']" :city="$company['city']" :area="$company['area']" :$socials :$shop/>
    @if (session('list_notice'))
        <div role="status" x-data="{ open: true }" x-show="open" class="on-dark fixed inset-x-4 bottom-20 z-40 flex items-center justify-between gap-3 bg-coal p-4 text-paper shadow-lg sm:left-6 sm:right-auto sm:max-w-md md:bottom-6">
            <p class="font-semibold">{{ session('list_notice') }} <a href="{{ route('list.show') }}" class="whitespace-nowrap underline">Voir ma liste</a></p>
            <button type="button" @click="open = false" class="min-h-11 shrink-0 px-2 font-bold">Fermer</button>
        </div>
    @endif
    @if ($whatsapp)<nav aria-label="WhatsApp" class="max-lg:hidden"><x-public.whatsapp-button :href="$whatsapp"/></nav>@endif
    {{-- Elle recouvrirait les formulaires ; ces pages proposent déjà le devis et WhatsApp. --}}
    @unless (request()->routeIs('quote', 'list.show'))
        <div class="h-17 bg-ink lg:hidden"></div>
        <x-public.action-bar :$whatsapp/>
    @endunless
</body>
</html>