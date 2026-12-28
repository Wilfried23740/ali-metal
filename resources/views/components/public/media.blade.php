{{-- Photo ou, à défaut, dessin d'élévation. Signale toujours les images de démonstration. --}}
@props(['picture' => null, 'sizes' => '100vw', 'alt' => '', 'demo' => false, 'eager' => false, 'drawing' => 'window'])

<div {{ $attributes->class('relative overflow-hidden bg-alu') }}>
    @if ($picture)
        <img src="{{ $picture->url() }}" srcset="{{ $picture->srcset() }}" sizes="{{ $sizes }}" width="{{ $picture->width }}" height="{{ $picture->height }}" alt="{{ $alt }}" @if ($eager) fetchpriority="high" @else loading="lazy" @endif decoding="async" class="size-full object-cover transition-transform duration-500 group-hover:scale-[1.03]">
        @if ($demo)
            <x-ui.badge tone="demo" class="absolute left-3 top-3">Illustration</x-ui.badge>
        @endif
    @else
        <x-public.elevation :type="$drawing" class="size-full p-6"/>
    @endif
</div>
