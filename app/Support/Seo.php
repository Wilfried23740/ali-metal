<?php

namespace App\Support;

use App\Enums\Availability;
use App\Enums\PriceType;
use App\Models\Product;

/** Données structurées Schema.org. Seules les informations renseignées sont publiées. */
final class Seo
{
    /** @param array<string, string|null> $company */
    public static function business(array $company): array
    {
        $image = $company['hero_image_is_demo'] ? null : Picture::from($company['hero_image'])?->url();

        return self::filled([
            '@context' => 'https://schema.org',
            '@type' => 'HomeAndConstructionBusiness',
            '@id' => url('/').'#entreprise',
            'name' => $company['name'],
            'url' => url('/'),
            'description' => $company['description'],
            'logo' => Picture::from($company['logo'])?->url() ?? asset('images/logo.webp'),
            'image' => $image,
            'telephone' => $company['phone'],
            'email' => $company['email'],
            'address' => $company['city'] || $company['address'] ? self::filled([
                '@type' => 'PostalAddress',
                'streetAddress' => $company['address'],
                'addressLocality' => $company['city'],
                'addressCountry' => 'CM',
            ]) : null,
            'areaServed' => ['@type' => 'Country', 'name' => 'Cameroun'],
            'sameAs' => array_values(array_filter([$company['facebook'], $company['instagram'], $company['tiktok'], $company['linkedin']])),
        ]);
    }

    /** Prix indicatif d'un article réel, publié seulement s'il est fixe. */
    public static function product(Product $product): array
    {
        return self::filled([
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => $product->name,
            'description' => $product->summary,
            'sku' => $product->reference,
            'category' => $product->category->name,
            'image' => $product->image_is_demo ? null : $product->picture()?->url(),
            'offers' => $product->price_type === PriceType::Fixed ? [
                '@type' => 'Offer',
                'price' => $product->price,
                'priceCurrency' => 'XAF',
                'availability' => 'https://schema.org/'.($product->availability === Availability::InStock ? 'InStock' : 'BackOrder'),
                'url' => route('products.show', $product->slug),
            ] : null,
        ]);
    }

    /** @param array<string, string> $trail Libellé => URL. */
    public static function breadcrumbs(array $trail): array
    {
        $position = 0;

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => array_map(function (string $name, string $url) use (&$position): array {
                return ['@type' => 'ListItem', 'position' => ++$position, 'name' => $name, 'item' => $url];
            }, array_keys($trail), $trail),
        ];
    }

    private static function filled(array $data): array
    {
        return array_filter($data, fn (mixed $value) => $value !== null && $value !== '' && $value !== []);
    }
}
