{{-- Attend une réalisation avec les relations « cover » et « service » préchargées. --}}
@props(['project', 'level' => 3])

<article {{ $attributes->class('group relative') }}>
    <x-public.media :picture="$project->cover?->picture()" :alt="$project->cover?->alt" :demo="$project->is_demo || $project->cover?->is_demo" :drawing="$project->service->drawing()"
        sizes="(min-width: 64rem) 27rem, (min-width: 40rem) 50vw, 100vw" class="aspect-[4/3] cut-corner"/>
    <h{{ $level }} class="mt-4 text-lg font-extrabold leading-snug">
        <a href="{{ route('projects.show', $project->slug) }}" class="after:absolute after:inset-0 group-hover:underline">{{ $project->title }}</a>
    </h{{ $level }}>
    <p class="mt-1 text-steel-dark">{{ collect([$project->service->name, $project->location])->filter()->join(', ') }}</p>
</article>