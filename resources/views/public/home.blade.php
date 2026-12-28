<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ config('app.name') }}</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="grid min-h-dvh place-items-center bg-[#17191C] p-6 font-sans text-[#F7F7F5]">
    <main class="max-w-xl">
        <h1 class="text-4xl font-extrabold">{{ config('app.name') }}</h1>
        <p class="mt-4 text-lg">Site en construction.</p>
    </main>
</body>
</html>
