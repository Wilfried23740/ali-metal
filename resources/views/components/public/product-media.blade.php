@props(['product', 'sizes' => '100vw', 'eager' => false])

@if ($picture = $product->picture())
    <x-public.media :$picture :alt="$product->image_alt ?: $product->name" :$sizes :$eager {{ $attributes }}/>
@else
    <div {{ $attributes->class('bg-sand/55') }}><x-public.product-drawing :type="$product->drawing()" class="size-full p-5"/></div>
@endif
