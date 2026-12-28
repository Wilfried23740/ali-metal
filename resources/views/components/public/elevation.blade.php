{{-- Dessin d'élévation affiché lorsqu'aucune photo n'est disponible. --}}
@props(['type' => 'window'])

@php
    // Début et fin de l'ouvrage, pour que la ligne de cote ait sa largeur exacte.
    [$x1, $x2] = match ($type) {
        'door' => [130, 270],
        'facade', 'gate' => [60, 340],
        'beam' => [50, 350],
        default => [80, 320],
    };
@endphp

<svg viewBox="0 0 400 300" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" {{ $attributes->class('text-steel-dark') }}>
    @switch($type)
        @case('door')
            <path d="M130 40h140v210H130zM140 50h120v200H140zM140 110h120M140 180h120"/>
            <path d="M160 50v200M180 50v200M200 50v200M220 50v200M240 50v200" stroke-width="1.5"/>
            <circle cx="250" cy="146" r="5" fill="currentColor"/>
            @break
        @case('facade')
            <path d="M60 40h280v210H60zM130 40v210M200 40v210M270 40v210M60 110h280M60 180h280"/>
            <path d="M75 95l40-40M145 165l40-40M215 95l40-40M285 235l40-40" stroke-width="1"/>
            @break
        @case('gate')
            <path d="M60 60h16v190H60zM324 60h16v190h-16zM76 110Q138 70 200 70v170H76zM324 110Q262 70 200 70v170h124M76 200h248"/>
            <path d="M97 98v142M118 88v152M139 80v160M160 75v165M180 72v168M220 72v168M240 75v165M261 80v160M282 88v152M303 98v142" stroke-width="1.5"/>
            @break
        @case('beam')
            <path d="M50 230h300M70 230V90h20v140M310 230V90h20v140M50 70h300v20H50z"/>
            <path d="M90 130l40-40M310 130l-40-40M90 146l56-56M310 146l-56-56" stroke-width="1.5"/>
            <path d="M60 80h280" stroke-width="1"/>
            @break
        @default
            <path d="M80 50h240v200H80zM90 60h110v180H90zM200 60h110v180H200zM100 70h90v160h-90zM210 70h90v160h-90z"/>
            <path d="M115 165l55-55M225 165l55-55M125 190l50-50M235 190l50-50" stroke-width="1"/>
            <path d="M196 140v24M204 140v24" stroke-width="3"/>
    @endswitch
    <g class="text-copper" stroke-width="1.5"><path d="M{{ $x1 }} 274H{{ $x2 }}M{{ $x1 }} 267v14M{{ $x2 }} 267v14M{{ $x1 - 5 }} 279l10-10M{{ $x2 - 5 }} 279l10-10"/></g>
</svg>
