{{--
    Ouverture : les deux portes du logo s'ouvrent sur la photo d'accueil, une fois par visite.
    Animation en CSS seul : sans JavaScript, les portes s'ouvrent quand même. Le script permet de les passer.
--}}
@props(['logo' => null])

<div class="doors" aria-hidden="true" data-doors>
    <div class="doors-leaf doors-left">
        <span class="doors-bar inset-y-4 left-1/2 w-2 -translate-x-1/2"></span>
        <span class="doors-bar inset-x-4 top-[64%] h-2"></span>
        <span class="doors-handle"></span>
    </div>
    <div class="doors-leaf doors-right">
        <x-public.ironwork viewBox="-130 -20 460 520" :offsets="[-180, 180]" preserveAspectRatio="xMidYMid slice" class="absolute inset-4 size-[calc(100%-2rem)]"/>
    </div>
    <div class="doors-mark"><x-ui.logo :image="$logo" alt="" class="h-40 md:h-56"/></div>
</div>
