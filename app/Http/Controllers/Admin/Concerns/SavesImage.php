<?php

namespace App\Http\Controllers\Admin\Concerns;

use App\Services\ImageStorage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Throwable;

/** Enregistre un modèle HasSingleImage avec les champs « image » et « remove_image » du formulaire. */
trait SavesImage
{
    private function saveWithImage(Model $model, array $fields, Request $request, string $directory): void
    {
        $images = app(ImageStorage::class);
        $path = null;

        if ($file = $request->file('image')) {
            // Une photo envoyée par l'administrateur n'est plus une image de démonstration.
            $path = $images->store($file->getPathname(), $directory);
            $fields = ['image_path' => $path, 'image_is_demo' => false] + $fields;
        } elseif ($request->boolean('remove_image')) {
            $fields = ['image_path' => null, 'image_alt' => null, 'image_is_demo' => false] + $fields;
        }

        try {
            $model->fill($fields)->save();
        } catch (Throwable $e) {
            $images->delete($path);

            throw $e;
        }
    }
}
