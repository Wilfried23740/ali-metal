{{-- Une à cinq réalisations, sans case vide. --}}
@props(['projects'])

<ul class="mosaic mosaic-{{ $projects->count() }}" data-reveal>
    @foreach ($projects as $project)
        <x-public.project-tile :$project :large="$loop->first" :sizes="$loop->first ? '(min-width: 64rem) 40rem, 100vw' : '(min-width: 64rem) 20rem, 50vw'"/>
    @endforeach
</ul>
