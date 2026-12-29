{{-- N'utilise pas la base : doit s'afficher même si elle est en panne. --}}
@props(['code', 'title'])

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ $title }} | {{ config('app.name') }}</title>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    @fonts
    @vite(['resources/css/public.css'])
</head>
<body class="on-dark grid min-h-dvh place-items-center bg-coal font-sans text-paper antialiased">
    <main class="shell max-w-2xl py-16">
        <a href="/" aria-label="{{ config('app.name') }}, accueil"><x-ui.logo light class="h-28"/></a>
        <h1 class="mt-12 text-4xl font-extrabold tracking-tight md:text-5xl">{{ $title }}</h1>
        <p class="mt-4 text-lg leading-relaxed text-steel-light">{{ $slot }}</p>
        <div class="mt-8 flex flex-wrap gap-3">{{ $actions ?? '' }}</div>
        <p class="mt-12 text-sm text-steel-light">Erreur {{ $code }}</p>
    </main>
</body>
</html>
