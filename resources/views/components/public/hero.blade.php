{{-- Ouverture plein écran : photo en fond, voile progressif derrière le texte. --}}
@props(['title', 'picture' => null, 'alt' => '', 'demo' => false])

<section {{ $attributes->class('on-dark relative isolate flex min-h-[min(calc(100svh-4.5rem),50rem)] items-end overflow-hidden bg-coal text-paper lg:items-center') }}>
    @if ($picture)
        <img src="{{ $picture->url() }}" srcset="{{ $picture->srcset() }}" sizes="100vw" alt="{{ $alt }}" fetchpriority="high" decoding="async" class="absolute inset-0 -z-20 size-full object-cover object-[62%_40%] lg:object-[50%_45%]">
    @endif
    @if ($picture && $demo)
        <x-ui.badge tone="demo" class="absolute right-4 top-4 md:right-6 md:top-6">Illustration</x-ui.badge>
    @endif

    <div class="relative mt-52 w-full lg:static lg:mt-0">
    <div class="hero-shade absolute inset-x-0 -top-36 bottom-0 -z-10 lg:top-0" aria-hidden="true"></div>
    <div class="shell pb-24 lg:py-20">
        <div class="max-w-xl" data-hero-text>
            <h1 class="text-4xl font-extrabold leading-[1.08] tracking-tight sm:text-5xl xl:text-6xl">{{ $title }}</h1>
            @if ($slot->hasActualContent())<p class="mt-5 max-w-lg text-lg font-medium leading-relaxed">{{ $slot }}</p>@endif
            @isset($actions)
                <div class="mt-8 flex flex-col gap-3 sm:flex-row">{{ $actions }}</div>
            @endisset
        </div>
    </div>
    </div>
</section>
