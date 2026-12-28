@props(['title' => null, 'description' => null, 'noindex' => false, 'company' => [], 'whatsapp' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? "$title | ".config('app.name') : config('app.name') }}</title>
    @if ($description)<meta name="description" content="{{ $description }}">@endif
    @if ($noindex)<meta name="robots" content="noindex">@endif
    <meta name="theme-color" content="#ffffff">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    @fonts
    @vite(['resources/css/public.css', 'resources/js/public.js'])
</head>
<body class="bg-paper font-sans text-coal antialiased">
    <a href="#contenu" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:bg-white focus:p-4 focus:font-bold">Aller au contenu</a>
    <x-public.header :name="$company['name'] ?? config('app.name')" :logo="$company['logo'] ?? null"/>
    <main id="contenu" tabindex="-1" class="outline-none">{{ $slot }}</main>
    <x-public.footer :attributes="new \Illuminate\View\ComponentAttributeBag($company)"/>
    <x-public.whatsapp-button :href="$whatsapp"/>
</body>
</html>
