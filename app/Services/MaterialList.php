<?php

namespace App\Services;

use App\Enums\PriceType;
use App\Models\Product;
use App\Support\Money;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cookie;

/**
 * « Ma liste » du visiteur : articles et quantités, dans un cookie chiffré. Rien n'est enregistré
 * en base avant l'envoi, et les prix viennent toujours du catalogue.
 */
class MaterialList
{
    public const COOKIE = 'ma_liste';

    public const MAX_ITEMS = 30;

    public const MAX_QUANTITY = 9999;

    private const MINUTES = 60 * 24 * 30;

    /** @var array<int, float> Quantités par identifiant d'article. */
    private array $quantities;

    /** @var Collection<int, array{product: Product, quantity: float, total: int|null}>|null */
    private ?Collection $items = null;

    public function __construct(Request $request)
    {
        $stored = $request->cookie(self::COOKIE);
        $stored = is_string($stored) ? json_decode($stored, true) : null;

        $this->quantities = collect(is_array($stored) ? $stored : [])
            ->filter(fn ($quantity, $id) => is_int($id) && is_numeric($quantity) && $quantity > 0 && $quantity <= self::MAX_QUANTITY)
            ->map(fn ($quantity) => (float) $quantity)->take(self::MAX_ITEMS)->all();
    }

    /** Ne compte que les articles encore en vente. */
    public function count(): int
    {
        return $this->items()->count();
    }

    public function isFull(): bool
    {
        return $this->count() >= self::MAX_ITEMS;
    }

    public function quantity(Product $product): float
    {
        return $this->quantities[$product->id] ?? 0;
    }

    /** Une quantité nulle retire l'article. */
    public function set(Product $product, float $quantity): void
    {
        // Une barre ou une pièce ne se vend pas en fraction.
        $quantity = $product->unit->isDivisible() ? round($quantity, 2) : ceil($quantity);

        if ($quantity > 0) {
            $this->quantities[$product->id] = min($quantity, self::MAX_QUANTITY);
        } else {
            unset($this->quantities[$product->id]);
        }

        $this->save();
    }

    public function clear(): void
    {
        $this->quantities = [];
        $this->save();
    }

    /** @return Collection<int, array{product: Product, quantity: float, total: int|null}> */
    public function items(): Collection
    {
        if (! $this->quantities) {
            return collect();
        }

        return $this->items ??= Product::published()->with('category')->whereKey(array_keys($this->quantities))->get()
            ->sortBy(fn (Product $product) => array_search($product->id, array_keys($this->quantities)))
            ->map(fn (Product $product) => [
                'product' => $product,
                'quantity' => $this->quantities[$product->id],
                'total' => $product->price === null ? null : (int) round($product->price * $this->quantities[$product->id]),
            ])->values();
    }

    /** Somme des articles dont le prix est affiché. */
    public function total(): int
    {
        return (int) $this->items()->sum('total');
    }

    /** Vrai si la somme ne couvre pas tout : prix sur demande ou « à partir de ». */
    public function isPartial(): bool
    {
        return $this->items()->contains(fn (array $item) => $item['product']->price_type !== PriceType::Fixed);
    }

    /** @return list<array<string, mixed>> Copie à joindre à la demande. */
    public function snapshot(): array
    {
        return $this->items()->map(fn (array $item) => [
            'product_id' => $item['product']->id,
            'name' => $item['product']->name,
            'reference' => $item['product']->reference,
            'unit' => $item['product']->unit->value,
            'quantity' => $item['quantity'],
            'price_type' => $item['product']->price_type->value,
            'price' => $item['product']->price,
        ])->all();
    }

    public function message(string $company): string
    {
        $lines = $this->items()->map(fn (array $item) => sprintf('- %s x %s (%s)', Money::quantity($item['quantity']), $item['product']->name, $item['product']->unit->label()));

        return "Bonjour $company, je souhaite un prix et la disponibilité pour :\n".$lines->join("\n")
            .($this->total() ? "\nTotal indicatif du site : ".Money::format($this->total()) : '');
    }

    private function save(): void
    {
        $this->items = null;
        Cookie::queue(self::COOKIE, json_encode((object) $this->quantities), self::MINUTES);
    }
}
