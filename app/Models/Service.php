<?php

namespace App\Models;

use App\Models\Concerns\HasSingleImage;
use App\Models\Concerns\HasSlug;
use Database\Factories\ServiceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Prestation de l'entreprise, qui sert aussi de catégorie au portfolio. */
#[Fillable(['name', 'summary', 'description', 'works', 'image_path', 'image_alt', 'image_is_demo', 'sort_order', 'is_published', 'seo_title', 'seo_description'])]
class Service extends Model
{
    /** @use HasFactory<ServiceFactory> */
    use HasFactory, HasSingleImage, HasSlug;

    protected $attributes = ['works' => '[]'];

    protected function casts(): array
    {
        return ['works' => 'array', 'image_is_demo' => 'boolean', 'is_published' => 'boolean'];
    }

    protected function slugSource(): string
    {
        return $this->name;
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    /** Articles de la boutique utilisés pour cette prestation. */
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class);
    }

    public function quoteRequests(): HasMany
    {
        return $this->hasMany(QuoteRequest::class);
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('sort_order')->orderBy('id');
    }

    /** Dessin affiché à la place d'une photo manquante (composant public/elevation). */
    public function drawing(): string
    {
        return match (true) {
            str_contains($this->slug, 'metallique') && ! str_contains($this->slug, 'fabrication') => 'door',
            str_contains($this->slug, 'vitre') => 'facade',
            str_contains($this->slug, 'ferronnerie') => 'gate',
            str_contains($this->slug, 'soudure') => 'beam',
            default => 'window',
        };
    }
}
