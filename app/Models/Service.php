<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use App\Services\ImageStorage;
use App\Support\Picture;
use Database\Factories\ServiceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Prestation de l'entreprise, qui sert aussi de catégorie au portfolio. */
#[Fillable(['name', 'summary', 'description', 'works', 'image_path', 'image_alt', 'image_is_demo', 'sort_order', 'is_published', 'seo_title', 'seo_description'])]
class Service extends Model
{
    /** @use HasFactory<ServiceFactory> */
    use HasFactory, HasSlug;

    protected $attributes = ['works' => '[]'];

    protected static function booted(): void
    {
        static::updated(function (self $service): void {
            if ($service->wasChanged('image_path')) {
                app(ImageStorage::class)->deleteAfterCommit($service->getPrevious()['image_path'] ?? null);
            }
        });

        static::deleted(fn (self $service) => app(ImageStorage::class)->deleteAfterCommit($service->image_path));
    }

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

    public function picture(): ?Picture
    {
        return Picture::from($this->image_path);
    }
}
