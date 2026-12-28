<?php

namespace App\Http\Requests\Admin\Concerns;

use Closure;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\Rules\File;

final class ImageRules
{
    private const TYPES = ['jpg', 'jpeg', 'png', 'webp'];

    /** Au-delà, le décodage épuiserait la mémoire du serveur. */
    private const MAX_MEGAPIXELS = 40;

    public const HINT = 'JPG, PNG ou WebP, 10 Mo maximum.';

    public const ACCEPT = '.jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp';

    /** Contrôle le type réel, l'extension, le poids et les dimensions. */
    public static function upload(int $minWidth = 600): array
    {
        return [
            File::types(self::TYPES)->max('10mb'),
            'extensions:'.implode(',', self::TYPES),
            function (string $attribute, mixed $value, Closure $fail) use ($minWidth): void {
                $size = $value instanceof UploadedFile && $value->isValid() ? @getimagesize($value->getPathname()) : false;

                match (true) {
                    ! $size => $fail('Ce fichier n\'est pas une image lisible.'),
                    $size[0] < $minWidth => $fail("L'image est trop petite : $minWidth pixels de large minimum."),
                    self::MAX_MEGAPIXELS * 1_000_000 < $size[0] * $size[1] => $fail('L\'image est trop grande : '.self::MAX_MEGAPIXELS.' mégapixels maximum.'),
                    default => null,
                };
            },
        ];
    }
}
