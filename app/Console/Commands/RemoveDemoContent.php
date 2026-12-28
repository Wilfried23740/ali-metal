<?php

namespace App\Console\Commands;

use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\Service;
use App\Services\ImageStorage;
use App\Services\SettingsRepository;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('ali:remove-demo {--force : Ne pas demander de confirmation}')]
#[Description('Supprime les réalisations et les images de démonstration, sans toucher aux contenus réels')]
class RemoveDemoContent extends Command
{
    public function handle(SettingsRepository $settings, ImageStorage $images): int
    {
        if (! $this->option('force') && ! $this->confirm('Supprimer définitivement tous les contenus de démonstration ?')) {
            $this->info('Rien n\'a été supprimé.');

            return self::SUCCESS;
        }

        $projects = Project::query()->where('is_demo', true)->get()->each->delete()->count();
        // Images de démonstration restées dans une réalisation réelle.
        $orphans = ProjectImage::query()->where('is_demo', true)->get()->each->delete()->count();
        $services = Service::query()->where('image_is_demo', true)->get()
            ->each->update(['image_path' => null, 'image_alt' => null, 'image_is_demo' => false])->count();

        if ($settings->get('hero_image_is_demo')) {
            $hero = $settings->get('hero_image');
            $settings->set(['hero_image' => null, 'hero_image_alt' => null, 'hero_image_is_demo' => null]);
            $images->delete($hero);
        }

        $this->info("Réalisations supprimées : $projects. Images retirées : ".($orphans + $services).'.');

        return self::SUCCESS;
    }
}
