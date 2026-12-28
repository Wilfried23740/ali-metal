<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

/**
 * Crée un slug unique à la création. Il ne change plus ensuite, pour préserver les liens
 * et le référencement. Le modèle définit slugSource().
 */
trait HasSlug
{
    abstract protected function slugSource(): string;

    protected static function bootHasSlug(): void
    {
        static::creating(function (self $model): void {
            $base = Str::limit(Str::slug($model->slug ?: $model->slugSource()), 200, '') ?: 'element';
            $slug = $base;

            for ($i = 2; static::query()->where('slug', $slug)->exists(); $i++) {
                $slug = "$base-$i";
            }

            $model->slug = $slug;
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
