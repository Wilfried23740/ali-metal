{{--
    Bandeau des pages intérieures, avec fil d'Ariane facultatif (libellé => URL).
    Une photo ou un dessin occupe la droite ; sinon, un motif : ferronnerie du logo, ou profilé aluminium avec motif="aluminium". $actions s'affiche sous le texte.
--}}
@props(['title', 'trail' => [], 'picture' => null, 'alt' => '', 'drawing' => null, 'motif' => null])

@php($visual = $picture || $drawing)

<div class="on-dark page-head {{ $visual ? 'has-visual' : '' }} bg-coal text-paper">
    <div class="page-head-text">
        @if ($trail)
            <nav aria-label="Fil d'Ariane" class="mb-3">
                <ol class="flex flex-wrap gap-x-2 text-sm font-semibold text-steel-light">
                    @foreach ($trail as $label => $url)
                        <li class="flex gap-2"><a href="{{ $url }}" class="underline hover:text-paper">{{ $label }}</a><span aria-hidden="true">/</span></li>
                    @endforeach
                </ol>
            </nav>
        @endif
        <x-public.heading :level="1" :$title>{{ $slot }}</x-public.heading>
        @isset($actions)<div class="mt-7">{{ $actions }}</div>@endisset
    </div>
    @if ($visual)
        <div class="page-head-photo"><x-public.media :$picture :$alt :drawing="$drawing ?? 'window'" eager sizes="(min-width: 64rem) 56vw, 100vw" class="size-full"/></div>
    @elseif ($motif === 'aluminium')
        <x-public.window-profile preserveAspectRatio="xMaxYMid slice" class="page-head-motif"/>
    @else
        <x-public.ironwork viewBox="-330 60 700 360" :offsets="[-360, -180, 180]" preserveAspectRatio="xMaxYMid slice" class="page-head-motif"/>
    @endif
</div>
