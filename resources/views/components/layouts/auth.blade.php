@props(['title'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title }} | {{ config('app.name') }}</title>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    @fonts
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="grid min-h-dvh place-items-center bg-coal p-5 font-sans text-coal antialiased">
    <main class="w-full max-w-md">
        <x-ui.logo class="mb-6 text-paper"/>
        <div class="rounded-sm bg-white p-6 sm:p-8">
            <h1 class="mb-6 text-2xl font-extrabold">{{ $title }}</h1>
            {{ $slot }}
        </div>
    </main>
</body>
</html>
