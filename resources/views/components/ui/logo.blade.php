{{-- $image : logo envoyé dans les paramètres. Sinon, logo fourni par l'entreprise ; `light` pour les fonds sombres. --}}
@props(['name' => config('app.name'), 'image' => null, 'light' => false, 'alt' => null])

<img src="{{ $image ?? asset($light ? 'images/logo-light.webp' : 'images/logo.webp') }}" alt="{{ $alt ?? $name }}" @unless ($image) width="320" height="280" @endunless {{ $attributes->class('w-auto') }}>
