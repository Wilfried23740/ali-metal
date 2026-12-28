@props(['product', 'sizes' => '100vw', 'eager' => false])

@if ($picture = $product->picture())
    <x-public.media :$picture :alt="$product->image_alt ?: $product->name" :demo="$product->image_is_demo" :$sizes :$eager {{ $attributes }}/>
@else
    <div {{ $attributes->class('bg-alu') }}><x-public.product-drawing :type="$product->drawing()" class="size-full p-5"/></div>
@endif
