{{-- Dessin affiché lorsqu'un article n'a pas de photo. --}}
@props(['type' => 'profile'])

<svg viewBox="0 0 400 300" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" aria-hidden="true" {{ $attributes->class('text-brand-dark') }}>
    @switch($type)
        @case('tube')
            <path d="M70 120h150v100H70zM84 134h122v72H84zM70 120l110-60h150L220 120M330 60v100l-110 60" fill="currentColor" fill-opacity=".08"/>
            @break
        @case('angle')
            <path d="M90 90h20v110h110v20H90zM90 90l110-50h20l-110 50M220 200l110-50v20l-110 50M110 200l110-50V40M220 150h110" fill="currentColor" fill-opacity=".08"/>
            @break
        @case('stile')
            <path fill-rule="evenodd" d="M150 60h100v130h-16v46h-14v-32h-40v32h-14v-46h-16zM164 74h72v44h-72zM164 132h72v44h-72z" fill="currentColor" fill-opacity=".14"/>
            @break
        @case('rail')
            <path d="M70 200h260v16H70zM120 200v-70a10 10 0 0 1 20 0v70M260 200v-70a10 10 0 0 1 20 0v70M70 200v-40h12v40M318 200v-40h12v40" fill="currentColor" fill-opacity=".14"/>
            @break
        @case('glass')
        @case('mirror')
            <path d="M120 60l150-25v190l-150 25zM120 60l-10-4v190l10 4M110 56l150-25 10 4" fill="currentColor" fill-opacity=".08"/>
            <path d="M145 170l75-85M150 205l95-108M200 205l45-52" stroke-width="1.5"/>
            @if ($type === 'mirror')<path d="M134 74l122-20v158l-122 20z" stroke-width="1.5"/>@endif
            @break
        @case('roller')
            <path d="M100 110h200v70H100z" fill="currentColor" fill-opacity=".08"/>
            <circle cx="150" cy="185" r="36" fill="#ece7e2"/><circle cx="250" cy="185" r="36" fill="#ece7e2"/>
            <circle cx="150" cy="185" r="12"/><circle cx="250" cy="185" r="12"/><path d="M120 128h24M256 128h24M70 224h260"/>
            @break
        @case('hinge')
            <path d="M110 60h76v180h-76zM214 60h76v180h-76z" fill="currentColor" fill-opacity=".08"/><path d="M186 50h28v200h-28zM186 100h28M186 150h28M186 200h28"/>
            <circle cx="140" cy="90" r="8"/><circle cx="140" cy="150" r="8"/><circle cx="140" cy="210" r="8"/><circle cx="260" cy="90" r="8"/><circle cx="260" cy="150" r="8"/><circle cx="260" cy="210" r="8"/>
            @break
        @case('lock')
            <path d="M150 45h100v210H150z" fill="currentColor" fill-opacity=".08"/><path d="M250 95h28v40h-28M250 175h20v24h-20"/>
            <circle cx="200" cy="105" r="18"/><circle cx="200" cy="105" r="5"/><path d="M200 172a16 16 0 0 1 9 29v24h-18v-24a16 16 0 0 1 9-29z"/>
            @break
        @case('handle')
            <path d="M120 50h50v200h-50z" fill="currentColor" fill-opacity=".08"/><path d="M135 100h145a12 12 0 0 1 0 24H135z" fill="#ece7e2"/><circle cx="145" cy="185" r="9"/><path d="M145 194v20"/>
            @break
        @case('seal')
            <path d="M200 60a90 90 0 1 0 90 90M200 85a65 65 0 1 0 65 65M200 110a40 40 0 1 0 40 40M200 60h110v25H200M200 85v25" />
            @break
        @case('cartridge')
            <path d="M80 110h190v80H80z" fill="currentColor" fill-opacity=".08"/><path d="M270 125h20v50h-20M290 138l70 8v8l-70 8M80 104h-8v92h8M110 110v80M240 110v80"/>
            @break
        @case('screw')
            <path d="M90 115h22v70H90zM112 135h170l40 15-40 15H112z" fill="currentColor" fill-opacity=".08"/><path d="M140 128l12 44M165 128l12 44M190 128l12 44M215 128l12 44M240 128l12 44M265 128l12 44"/>
            @break
        @default
            <path fill-rule="evenodd" d="M80 190h240v24H80zM96 90h20v100H96zM190 90h20v100h-20zM284 90h20v100h-20zM80 80h52v14H80zM174 80h52v14h-52zM268 80h52v14h-52z" fill="currentColor" fill-opacity=".14"/>
    @endswitch
</svg>
