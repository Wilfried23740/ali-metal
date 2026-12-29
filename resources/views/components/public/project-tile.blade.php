{{-- Photo pleine et légende posée dessus. Relations « cover » et « service » préchargées. --}}
@props(['project', 'level' => 3, 'large' => false, 'sizes' => '(min-width: 64rem) 27rem, 100vw'])

<li {{ $attributes->class('tile group relative overflow-hidden bg-alu') }}>
    <x-public.media :picture="$project->cover?->picture()" :alt="$project->cover?->alt" :drawing="$project->service->drawing()" :$sizes class="!absolute inset-0"/>
    <div class="tile-caption">
        <h{{ $level }} class="{{ $large ? 'text-xl md:text-2xl' : 'text-base md:text-lg' }} font-extrabold leading-tight"><a href="{{ route('projects.show', $project->slug) }}" class="after:absolute after:inset-0">{{ $project->title }}</a></h{{ $level }}>
        <p class="mt-1 text-sm">{{ collect([$project->service->name, $project->location])->filter()->join(', ') }}</p>
    </div>
</li>
