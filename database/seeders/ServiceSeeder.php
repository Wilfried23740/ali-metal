<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/** Les cinq prestations de départ. Ne modifie jamais une prestation existante. */
class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->services() as $order => $service) {
            if (Service::query()->where('slug', Str::slug($service['name']))->doesntExist()) {
                Service::create($service + ['sort_order' => $order + 1, 'is_published' => true]);
            }
        }
    }

    /** @return list<array<string, mixed>> */
    private function services(): array
    {
        return [
            [
                'name' => 'Menuiserie aluminium',
                'summary' => 'Fenêtres, portes, baies vitrées et cloisons en aluminium, fabriquées et posées sur mesure.',
                'description' => "L'aluminium est léger, résiste à la corrosion et demande peu d'entretien : il convient aux maisons comme aux bâtiments professionnels.\n\nNous fabriquons et installons vos ouvertures aux dimensions relevées sur place, en construction neuve ou en rénovation.",
                'works' => ['Fenêtres en aluminium', 'Portes en aluminium', 'Baies vitrées', 'Cloisons en aluminium', 'Structures et ouvertures en aluminium', 'Aménagements personnalisés'],
                'seo_title' => 'Menuiserie aluminium à Yaoundé',
                'seo_description' => 'Fabrication et installation de fenêtres, portes, baies vitrées et cloisons en aluminium, sur mesure, à Yaoundé et dans tout le Cameroun.',
            ],
            [
                'name' => 'Menuiserie métallique',
                'summary' => 'Portes de sécurité, fenêtres métalliques et grilles de protection pour vos bâtiments.',
                'description' => "Portes, fenêtres et grilles métalliques protègent les accès de votre maison, de votre commerce ou de vos locaux.\n\nChaque ouvrage est adapté à l'ouverture, à l'usage prévu et au style du bâtiment.",
                'works' => ['Portes métalliques', 'Portes de sécurité', 'Fenêtres métalliques', 'Grilles de protection', 'Structures métalliques sur mesure'],
                'seo_title' => 'Menuiserie métallique : portes, fenêtres et grilles',
                'seo_description' => 'Portes métalliques, portes de sécurité, fenêtres et grilles de protection sur mesure, à Yaoundé et partout au Cameroun.',
            ],
            [
                'name' => 'Vitrerie et façades vitrées',
                'summary' => 'Vitrines, façades, portes et cloisons vitrées pour les commerces, les bureaux et les bâtiments.',
                'description' => "Le verre apporte de la lumière et met en valeur un commerce, un bureau ou un immeuble.\n\nNous réalisons et installons des vitrines, des façades et des aménagements vitrés adaptés à vos locaux.",
                'works' => ['Vitrines commerciales', 'Façades vitrées', 'Cloisons vitrées', 'Portes vitrées', 'Aménagements vitrés pour commerces et bâtiments'],
                'seo_title' => 'Vitrerie, vitrines et façades vitrées',
                'seo_description' => 'Vitrines commerciales, façades, portes et cloisons vitrées : fabrication et installation à Yaoundé et dans tout le Cameroun.',
            ],
            [
                'name' => 'Ferronnerie',
                'summary' => "Portails, garde-corps, rampes d'escalier et ouvrages décoratifs en métal.",
                'description' => "La ferronnerie allie protection et décoration, du portail d'entrée à la rampe d'escalier.\n\nLignes contemporaines ou motifs travaillés : le dessin de l'ouvrage est défini avec vous avant la fabrication.",
                'works' => ['Portails métalliques', 'Portes décoratives', 'Garde-corps', "Rampes d'escalier", 'Balustrades', 'Ouvrages métalliques décoratifs'],
                'seo_title' => 'Ferronnerie à Yaoundé : portails et garde-corps',
                'seo_description' => "Portails, garde-corps, rampes d'escalier, balustrades et ouvrages décoratifs en métal, sur mesure, à Yaoundé et au Cameroun.",
            ],
            [
                'name' => 'Soudure et fabrication métallique',
                'summary' => 'Soudure, assemblage, structures et réparations métalliques selon votre besoin.',
                'description' => "Certains projets ne correspondent à aucun modèle : une structure à créer, une pièce à assembler, un ouvrage à réparer.\n\nNous étudions votre demande et réalisons les travaux de soudure et d'assemblage nécessaires.",
                'works' => ['Travaux de soudure', 'Assemblage métallique', 'Fabrication de structures', 'Réparations', 'Travaux métalliques personnalisés'],
                'seo_title' => 'Soudure et fabrication métallique au Cameroun',
                'seo_description' => 'Travaux de soudure, assemblage, structures et réparations métalliques sur mesure, à Yaoundé et partout au Cameroun.',
            ],
        ];
    }
}
