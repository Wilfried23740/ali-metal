@props(['title' => null, 'hint' => null])

<section {{ $attributes->class('border border-line bg-white p-5 md:p-6') }}>
    @if ($title)<h2 class="text-lg font-extrabold">{{ $title }}</h2>@endif
    @if ($hint)<p class="mt-1 text-sm text-steel-dark">{{ $hint }}</p>@endif
    <div @class(['space-y-5', 'mt-5' => $title])>{{ $slot }}</div>
</section>
