@props(['product'])

<p {{ $attributes }}>
    @if ($product->price === null)
        <span class="font-extrabold">Prix sur demande</span>
    @else
        @if ($product->price_type === \App\Enums\PriceType::From)<span class="block text-sm text-steel-dark">À partir de</span>@endif
        <span class="font-extrabold">{{ $product->priceLabel() }}</span> <span class="whitespace-nowrap text-sm text-steel-dark">/ {{ $product->unit->label() }}</span>
    @endif
</p>
