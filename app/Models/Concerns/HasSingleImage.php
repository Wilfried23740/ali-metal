<?php

namespace App\Models\Concerns;

use App\Services\ImageStorage;
use App\Support\Picture;

/** Modèle avec une image dans image_path : l'ancien fichier est effacé au remplacement et à la suppression. */
trait HasSingleImage
{
    protected static function bootHasSingleImage(): void
    {
        static::updated(function (self $model): void {
            if ($model->wasChanged('image_path')) {
                app(ImageStorage::class)->deleteAfterCommit($model->getPrevious()['image_path'] ?? null);
            }
        });

        static::deleted(fn (self $model) => app(ImageStorage::class)->deleteAfterCommit($model->image_path));
    }

    public function picture(): ?Picture
    {
        return Picture::from($this->image_path);
    }
}
