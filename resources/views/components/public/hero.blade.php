{{-- Ouverture plein écran : photo en fond, voile progressif derrière le texte. --}}
@props(['title', 'picture' => null, 'alt' => ''])

<section {{ $attributes->class('hero on-dark relative isolate flex min-h-[min(calc(100svh-5.5rem),50rem)] items-end overflow-hidden bg-coal text-paper lg:items-center') }}>
    @if ($picture)
        <img src="{{ $picture->url() }}" srcset="{{ $picture->srcset() }}" sizes="100vw" alt="{{ $alt }}" fetchpriority="high" decoding="async" class="hero-photo absolute inset-0 -z-20 size-full object-cover object-[62%_40%] lg:object-[50%_45%]">
    @endif

    <div class="relative mt-52 w-full lg:static lg:mt-0">
    <div class="hero-shade absolute inset-x-0 -top-36 bottom-0 -z-10 lg:top-0" aria-hidden="true"></div>
    <div class="shell pb-24 lg:py-20">
        <div class="hero-text max-w-xl" data-hero-text>
            <h1 class="text-[2.125rem] font-extrabold leading-[1.1] tracking-tight sm:text-5xl xl:text-[3.5rem]">{{ $title }}</h1>
            @if ($slot->hasActualContent())<p class="mt-5 max-w-lg text-lg font-medium leading-relaxed">{{ $slot }}</p>@endif
            @isset($actions)
                <div class="mt-8 flex flex-col gap-3 sm:flex-row">{{ $actions }}</div>
            @endisset
        </div>
    </div>
    </div>
</section>
