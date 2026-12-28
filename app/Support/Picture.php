<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

/**
 * Image publiée en plusieurs largeurs. Le chemin enregistré en base porte les dimensions
 * de la plus grande version, par exemple « services/ab12_1448x1086 ».
 */
final readonly class Picture
{
    public const WIDTHS = [480, 960, 1920];

    private function __construct(public string $path, public int $width, public int $height) {}

    public static function from(?string $path): ?self
    {
        return $path && preg_match('/_(\d+)x(\d+)$/', $path, $size)
            ? new self($path, (int) $size[1], (int) $size[2])
            : null;
    }

    /** @return array<int, string> Fichiers du disque public, indexés par largeur réelle. */
    public function files(): array
    {
        $files = [];

        foreach (self::WIDTHS as $width) {
            if ($width < $this->width) {
                $files[$width] = "{$this->path}-$width.webp";
            }
        }

        return $files + [$this->width => "{$this->path}.webp"];
    }

    public function url(): string
    {
        return Storage::disk('public')->url("{$this->path}.webp");
    }

    public function srcset(): string
    {
        return collect($this->files())
            ->map(fn (string $file, int $width) => Storage::disk('public')->url($file)." {$width}w")
            ->join(', ');
    }
}
