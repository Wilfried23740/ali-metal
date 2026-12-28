{{-- Tête des pages intérieures, avec fil d'Ariane facultatif (libellé => URL). --}}
@props(['title', 'trail' => []])

<div class="border-b border-line bg-alu">
    <div class="shell py-10 md:py-16">
        @if ($trail)
            <nav aria-label="Fil d'Ariane" class="mb-3">
                <ol class="flex flex-wrap gap-x-2 text-sm font-semibold text-steel-dark">
                    @foreach ($trail as $label => $url)
                        <li class="flex gap-2"><a href="{{ $url }}" class="underline hover:text-coal">{{ $label }}</a><span aria-hidden="true">/</span></li>
                    @endforeach
                </ol>
            </nav>
        @endif
        <x-public.heading :level="1" :$title>{{ $slot }}</x-public.heading>
    </div>
</div>