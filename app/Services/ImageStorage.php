<?php

namespace App\Services;

use App\Support\Picture;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\ImageManager;
use Throwable;

/** Réencode les images en WebP, en plusieurs largeurs, sous un nom aléatoire. */
class ImageStorage
{
    private const QUALITY = 80;

    /**
     * @param  string  $source  Chemin d'un fichier déjà validé.
     * @return string Chemin à enregistrer en base, à lire avec Picture.
     */
    public function store(string $source, string $directory): string
    {
        // Une photo de téléphone occupe jusqu'à 160 Mo une fois décodée.
        if (ini_parse_quantity($limit = (string) ini_get('memory_limit')) < 384 * 1024 ** 2 && $limit !== '-1') {
            @ini_set('memory_limit', '384M');
        }

        $image = ImageManager::usingDriver(Driver::class)->decodePath($source)->scaleDown(width: max(Picture::WIDTHS));
        $path = sprintf('%s/%s_%dx%d', $directory, Str::lower(Str::random(24)), $image->width(), $image->height());

        try {
            // De la plus grande à la plus petite : chaque version réduit la précédente.
            foreach (array_reverse(Picture::from($path)->files(), true) as $width => $file) {
                $encoded = $image->scaleDown(width: $width)->encode(new WebpEncoder(self::QUALITY, strip: true));
                Storage::disk('public')->put($file, (string) $encoded);
            }
        } catch (Throwable $e) {
            $this->delete($path);

            throw $e;
        }

        return $path;
    }

    public function delete(?string $path): void
    {
        if ($picture = Picture::from($path)) {
            Storage::disk('public')->delete(array_values($picture->files()));
        }
    }

    /** Évite de perdre des fichiers si la transaction en cours est annulée. */
    public function deleteAfterCommit(?string $path): void
    {
        DB::afterCommit(fn () => $this->delete($path));
    }
}
