{{-- Une à trois réalisations sur une rangée. Seule, une réalisation occupe toute la largeur. --}}
@props(['projects'])

<ul data-reveal class="grid gap-4 md:gap-5 {{ [1 => '', 2 => 'sm:grid-cols-2'][$projects->count()] ?? 'sm:grid-cols-2 lg:grid-cols-3' }}">
    @foreach ($projects as $project)
        <x-public.project-tile :$project :large="$projects->count() === 1" :sizes="$projects->count() === 1 ? '(min-width: 80rem) 74rem, 100vw' : '(min-width: 40rem) 50vw, 100vw'"
            :class="$projects->count() === 1 ? 'aspect-[4/3] cut-corner md:aspect-[21/9]' : 'aspect-[4/3] cut-corner'"/>
    @endforeach
</ul>
