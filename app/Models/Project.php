<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['service_id', 'title', 'description', 'location', 'completed_on', 'is_demo', 'is_featured', 'is_published', 'seo_title', 'seo_description'])]
class Project extends Model
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory, HasSlug;

    protected static function booted(): void
    {
        // La cascade SQL n'émet pas d'événement : les images sont supprimées une à une
        // pour que leurs fichiers le soient aussi.
        static::deleting(fn (self $project) => $project->images()->get()->each->delete());
    }

    protected function casts(): array
    {
        return ['completed_on' => 'date', 'is_demo' => 'boolean', 'is_featured' => 'boolean', 'is_published' => 'boolean'];
    }

    protected function slugSource(): string
    {
        return $this->title;
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProjectImage::class)->orderBy('sort_order')->orderBy('id');
    }

    /** La couverture est la première image dans l'ordre d'affichage. */
    public function cover(): HasOne
    {
        return $this->hasOne(ProjectImage::class)->ofMany(['sort_order' => 'min', 'id' => 'min']);
    }

    /** Une réalisation n'est visible que si sa catégorie l'est aussi. */
    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true)->whereHas('service', fn (Builder $service) => $service->published());
    }

    public function scopeLatestFirst(Builder $query): void
    {
        $query->orderByDesc('completed_on')->orderByDesc('id');
    }
}
