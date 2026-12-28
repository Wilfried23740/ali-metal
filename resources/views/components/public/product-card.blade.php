@props(['product', 'level' => 3])

<article {{ $attributes->class('group relative flex flex-col border border-line bg-white transition-colors hover:border-coal') }}>
    <x-public.product-media :$product sizes="(min-width: 64rem) 20rem, 50vw" class="aspect-[4/3]"/>
    @if ($product->is_demo)<x-ui.badge tone="demo" class="absolute left-2 top-2">Exemple</x-ui.badge>@endif
    <div class="flex flex-1 flex-col p-4 md:p-5">
        <h{{ $level }} class="font-extrabold leading-snug md:text-lg">
            <a href="{{ route('products.show', $product->slug) }}" class="after:absolute after:inset-0 group-hover:underline">{{ $product->name }}</a>
        </h{{ $level }}>
        <p class="mt-1 hidden text-steel-dark sm:block">{{ $product->summary }}</p>
        <div class="mt-auto pt-4">
            <x-public.price :$product class="text-lg md:text-xl"/>
            <p class="mt-1 text-sm font-semibold {{ $product->availability === \App\Enums\Availability::InStock ? 'text-success' : 'text-glass-dark' }}">{{ $product->availability->label() }}</p>
        </div>
        <form method="post" action="{{ route('list.add', $product->slug) }}" class="relative z-10 mt-4">
            @csrf
            <input type="hidden" name="quantity" value="1">
            <x-ui.button type="submit" variant="outline" size="sm" class="w-full px-2!" aria-label="Ajouter à ma liste : {{ $product->name }}">Ajouter à ma liste</x-ui.button>
        </form>
    </div>
</article>
