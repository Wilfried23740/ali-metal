@props(['picture' => null])
<div {{ $attributes->class('aspect-[4/3] w-20 shrink-0 overflow-hidden bg-alu') }}>
    @if ($picture)<img src="{{ $picture->url() }}" srcset="{{ $picture->srcset() }}" sizes="80px" alt="" loading="lazy" class="size-full object-cover">@endif
</div>
