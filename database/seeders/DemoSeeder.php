<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Service;
use App\Services\ImageStorage;
use App\Services\SettingsRepository;
use Illuminate\Database\Seeder;

/**
 * Images d'illustration et réalisations fictives, toutes marquées « démonstration ».
 * Ne remplace jamais un contenu réel. Retrait : php artisan ali:remove-demo
 */
class DemoSeeder extends Seeder
{
    public function __construct(private readonly ImageStorage $images, private readonly SettingsRepository $settings) {}

    public function run(): void
    {
        if (! $this->settings->get('hero_image')) {
            $this->settings->set([
                'hero_image' => $this->store('couverture', 'site'),
                'hero_image_alt' => "Baie vitrée coulissante en aluminium anthracite ouverte sur la terrasse d'une villa",
                'hero_image_is_demo' => '1',
            ]);
        }

        $this->illustrateServices();

        if (Project::query()->doesntExist()) {
            $this->createProjects();
        }

        $this->call(DemoProductSeeder::class);
    }

    private function illustrateServices(): void
    {
        $images = [
            'menuiserie-aluminium' => ['prestation-aluminium', 'Fenêtre et porte-fenêtre coulissantes en aluminium anthracite'],
            'menuiserie-metallique' => ['prestation-metallique', 'Porte de sécurité en acier et fenêtre protégée par une grille'],
            'vitrerie-et-facades-vitrees' => ['prestation-vitrerie', "Vitrines et double porte vitrée d'un commerce"],
            'ferronnerie' => ['realisation-garde-corps', "Escalier équipé d'une rampe en acier noir"],
        ];

        foreach (Service::query()->whereIn('slug', array_keys($images))->whereNull('image_path')->get() as $service) {
            [$file, $alt] = $images[$service->slug];
            $service->update(['image_path' => $this->store($file, 'services'), 'image_alt' => $alt, 'image_is_demo' => true]);
        }
    }

    private function createProjects(): void
    {
        $projects = [
            ['ferronnerie', 'Portail coulissant et portillon', 'realisation-portail', 'Portail coulissant gris anthracite à lames horizontales, avec portillon assorti', true],
            ['vitrerie-et-facades-vitrees', 'Cloison vitrée de bureau', 'realisation-cloison', 'Bureau séparé par une cloison vitrée à profilés noirs', true],
            ['ferronnerie', "Garde-corps d'escalier", 'realisation-garde-corps', "Escalier équipé d'une rampe en acier noir", true],
            ['vitrerie-et-facades-vitrees', "Vitrines et porte d'un commerce", 'prestation-vitrerie', "Vitrines et double porte vitrée d'un commerce", false],
            ['menuiserie-metallique', 'Porte de sécurité et grille de fenêtre', 'prestation-metallique', 'Porte de sécurité en acier et fenêtre protégée par une grille', false],
            ['menuiserie-aluminium', 'Fenêtre et porte-fenêtre coulissantes', 'prestation-aluminium', 'Fenêtre et porte-fenêtre coulissantes en aluminium anthracite', false],
        ];
        $services = Service::query()->pluck('id', 'slug');

        // Ordre inversé : la dernière créée s'affiche en premier.
        foreach (array_reverse($projects) as [$service, $title, $file, $alt, $featured]) {
            if (! isset($services[$service])) {
                continue;
            }

            Project::create([
                'service_id' => $services[$service],
                'title' => $title,
                'description' => "Exemple de démonstration. Cette image illustre un type d'ouvrage et ne montre pas un chantier réalisé par l'entreprise.",
                'is_demo' => true,
                'is_featured' => $featured,
                'is_published' => true,
            ])->images()->create(['path' => $this->store($file, 'projects'), 'alt' => $alt, 'is_demo' => true]);
        }
    }

    private function store(string $file, string $directory): string
    {
        return $this->images->store(database_path("demo/images/$file.jpg"), $directory);
    }
}
