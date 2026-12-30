<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\Service;

/** Contenus d'exemple : présence et retrait, sans jamais toucher aux contenus réels. */
class DemoContent
{
    public function __construct(private readonly SettingsRepository $settings, private readonly ImageStorage $images) {}

    public function exists(): bool
    {
        return (bool) $this->settings->get('hero_image_is_demo')
            || Project::query()->where('is_demo', true)->exists()
            || ProjectImage::query()->where('is_demo', true)->exists()
            || Product::query()->where('is_demo', true)->orWhere('image_is_demo', true)->exists()
            || Service::query()->where('image_is_demo', true)->exists();
    }

    /** Le site public montre-t-il encore des images qui ne sont pas celles de l'entreprise ? */
    public function hasIllustrations(): bool
    {
        return config('app.plan_is_illustration') || $this->exists();
    }

    /** @return array{projects: int, products: int, images: int} Nombre d'éléments retirés. */
    public function remove(): array
    {
        $noImage = ['image_path' => null, 'image_alt' => null, 'image_is_demo' => false];

        $projects = Project::query()->where('is_demo', true)->get()->each->delete()->count();
        $products = Product::query()->where('is_demo', true)->get()->each->delete()->count();
        // Images de démonstration restées dans un contenu réel.
        $images = ProjectImage::query()->where('is_demo', true)->get()->each->delete()->count()
            + Service::query()->where('image_is_demo', true)->get()->each->update($noImage)->count()
            + Product::query()->where('image_is_demo', true)->get()->each->update($noImage)->count();
        // Une famille qui contient de vrais articles est conservée.
        ProductCategory::query()->where('is_demo', true)->whereDoesntHave('products')->get()->each->delete();

        if ($this->settings->get('hero_image_is_demo')) {
            $hero = $this->settings->get('hero_image');
            $this->settings->set(['hero_image' => null, 'hero_image_alt' => null, 'hero_image_is_demo' => null]);
            $this->images->delete($hero);
        }

        return ['projects' => $projects, 'products' => $products, 'images' => $images];
    }
}
