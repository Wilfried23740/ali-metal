<?php

namespace App\Models;

use App\Enums\Availability;
use App\Enums\PriceType;
use App\Enums\ProductUnit;
use App\Models\Concerns\HasSingleImage;
use App\Models\Concerns\HasSlug;
use App\Support\Money;
use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

/** Article vendu en boutique. Le site affiche un prix indicatif, il n'encaisse rien. */
#[Fillable(['product_category_id', 'name', 'reference', 'summary', 'description', 'unit', 'price_type', 'price', 'availability', 'image_path', 'image_alt', 'image_is_demo', 'is_demo', 'is_featured', 'sort_order', 'is_published'])]
class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory, HasSingleImage, HasSlug;

    protected static function booted(): void
    {
        static::saving(function (self $product): void {
            if ($product->price_type === PriceType::OnRequest) {
                $product->price = null;
            }

            if ($product->isDirty(['price', 'price_type', 'unit'])) {
                $product->price_updated_on = $product->price === null ? null : today();
            }
        });
    }

    protected function casts(): array
    {
        return [
            'unit' => ProductUnit::class,
            'price_type' => PriceType::class,
            'availability' => Availability::class,
            'price' => 'integer',
            'price_updated_on' => 'date',
            'image_is_demo' => 'boolean',
            'is_demo' => 'boolean',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    protected function slugSource(): string
    {
        return $this->name;
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'product_category_id');
    }

    /** Prestations dans lesquelles l'article est utilisé. */
    public function services(): BelongsToMany
    {
        return $this->belongsToMany(Service::class);
    }

    /** Un article n'est visible que si sa famille l'est aussi. */
    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true)->whereHas('category', fn (Builder $category) => $category->published());
    }

    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('sort_order')->orderBy('name')->orderBy('id');
    }

    /** Chaque mot doit figurer dans le nom, la référence ou le résumé. */
    public function scopeSearch(Builder $query, string $text): void
    {
        foreach (array_slice(preg_split('/\s+/u', trim($text), -1, PREG_SPLIT_NO_EMPTY), 0, 6) as $word) {
            $query->whereAny(['name', 'reference', 'summary'], 'like', '%'.addcslashes($word, '\\%_').'%');
        }
    }

    public function priceLabel(): string
    {
        return $this->price === null ? PriceType::OnRequest->label() : Money::format($this->price);
    }

    /** Dessin affiché à la place d'une photo manquante (composant public/product-drawing). */
    public function drawing(): string
    {
        $drawings = [
            'joint' => 'seal', 'fermeture' => 'lock', 'miroir' => 'mirror', 'verre' => 'glass', 'vitr' => 'glass', 'tube' => 'tube', 'corniere' => 'angle',
            'roulette' => 'roller', 'paumelle' => 'hinge', 'serrure' => 'lock', 'cylindre' => 'lock', 'ouvrant' => 'stile', 'rail' => 'rail', 'porte-battante' => 'stile', 'poignee' => 'handle',
            'cremone' => 'handle', 'silicone' => 'cartridge', 'mastic' => 'cartridge', 'vis' => 'screw', 'rivet' => 'screw', 'cheville' => 'screw',
        ];

        foreach ($drawings as $word => $drawing) {
            if (Str::contains("-$this->slug", "-$word")) {
                return $drawing;
            }
        }

        return 'profile';
    }
}
