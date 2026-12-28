{{-- Grille sans case vide : la première rangée passe à deux cartes quand il le faut. --}}
@props(['services'])

@php
    $wide = match ($services->count() % 3) { 2 => 2, 1 => 4, default => 0 };
    $wide = min($wide, $services->count());
@endphp

<div {{ $attributes->class('grid gap-6 sm:grid-cols-2 lg:grid-cols-6') }}>
    @foreach ($services as $service)
        <x-public.service-card :$service :class="$loop->index < $wide ? 'lg:col-span-3' : 'lg:col-span-2'"/>
    @endforeach
</div>