{{-- Fenêtre coulissante et coupe de son profilé aluminium : bandeau des pages de matériaux. --}}
<svg viewBox="0 0 700 360" fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round" stroke-linecap="round" aria-hidden="true" {{ $attributes }}>
    {{-- Cadre dormant, puis les deux vantaux --}}
    <path d="M40 46H470V314H40ZM52 58H458V302H52ZM40 46l12 12M470 46l-12 12M40 314l12-12M470 314l-12-12"/>
    <path d="M58 64H266V296H58ZM76 82H248V278H76ZM58 64l18 18M266 64l-18 18M58 296l18-18M266 296l-18-18"/>
    <path d="M266 64H452V296H266M266 82H434V278H266M452 64l-18 18M452 296l-18-18"/>
    <path d="M253 156v48M261 156v48M440 156v48M446 156v48"/>
    {{-- Reflets du verre et sens d'ouverture --}}
    <path d="M100 196l78-78M122 214l50-50M300 196l78-78M322 214l50-50M130 252h64m-12-9 12 9-12 9M384 252h-64m12-9-12 9 12 9" stroke-width="2"/>

    {{-- Barre de profilé à deux rails : les longueurs, de l'arrière vers l'avant, puis la coupe --}}
    <g fill="var(--color-coal)">
        <path d="M642 314l130 -190v-108L642 206Z"/><path d="M631 206H642l130 -190h-11Z"/><path d="M579 201H609l130 -190h-30Z"/><path d="M535 201H565l130 -190h-30Z"/><path d="M500 176H511l130 -190h-11Z"/>
        <path d="M500 314V176h11v70h32v-34h-8v-11h30v11h-8v34h30v-34h-8v-11h30v11h-8v34h30v-40h11v108Z"/>
        <path d="M511 257h34v46h-34ZM556 257h32v46h-32ZM599 257h32v46h-32Z"/>
    </g>
</svg>
