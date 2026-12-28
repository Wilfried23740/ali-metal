<?php

namespace App\Models;

use App\Services\ImageStorage;
use App\Support\Picture;
use Database\Factories\ProjectImageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['path', 'alt', 'is_demo', 'sort_order'])]
class ProjectImage extends Model
{
    /** @use HasFactory<ProjectImageFactory> */
    use HasFactory;

    protected static function booted(): void
    {
        static::deleted(fn (self $image) => app(ImageStorage::class)->deleteAfterCommit($image->path));
    }

    protected function casts(): array
    {
        return ['is_demo' => 'boolean'];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function picture(): ?Picture
    {
        return Picture::from($this->path);
    }
}
