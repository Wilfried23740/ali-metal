<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Database\Factories\ProductCategoryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Famille d'articles vendus en boutique. */
#[Fillable(['name', 'description', 'is_demo', 'sort_order', 'is_published'])]
class ProductCategory extends Model
{
    /** @use HasFactory<ProductCategoryFactory> */
    use HasFactory, HasSlug;

    protected function casts(): array
    {
        return ['is_demo' => 'boolean', 'is_published' => 'boolean'];
    }

    protected function slugSource(): string
    {
        return $this->name;
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('sort_order')->orderBy('id');
    }
}
