<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Service;
use Illuminate\Database\Seeder;

/**
 * Catalogue d'exemple, entièrement marqué « démonstration ». L'origine de chaque prix est notée
 * dans database/demo/CREDITS.md. Appelé par DemoSeeder, seulement si aucun article n'existe.
 */
class DemoProductSeeder extends Seeder
{
    public function run(): void
    {
        if (Product::query()->exists() || ProductCategory::query()->exists()) {
            return;
        }

        $services = Service::query()->pluck('id', 'slug');

        foreach ($this->catalogue() as $order => [$name, $description, $linked, $products]) {
            $category = ProductCategory::create(['name' => $name, 'description' => $description, 'is_demo' => true, 'sort_order' => $order + 1, 'is_published' => true]);

            foreach ($products as $position => [$product, $summary, $unit, $type, $price, $availability, $featured]) {
                $category->products()->create([
                    'name' => $product, 'summary' => $summary, 'unit' => $unit, 'price_type' => $type, 'price' => $price, 'availability' => $availability,
                    'is_featured' => $featured, 'is_demo' => true, 'is_published' => true, 'sort_order' => $position + 1,
                ])->services()->attach($services->only($linked)->values());
            }
        }
    }

    /** @return list<array{string, string, list<string>, list<array{string, string, string, string, int|null, string, bool}>}> */
    private function catalogue(): array
    {
        return [
            ['Profilés aluminium', 'Barres pour fenêtres, portes, cloisons et finitions.', ['menuiserie-aluminium'], [
                ['Profilé dormant pour coulissant', 'Cadre fixe de fenêtre coulissante, barre de 6 m.', 'bar', 'from', 18000, 'in_stock', true],
                ['Profilé ouvrant pour coulissant', 'Montant de vantail coulissant, barre de 6 m.', 'bar', 'from', 16000, 'in_stock', false],
                ['Rail bas pour coulissant', 'Rail à deux voies, barre de 6 m.', 'bar', 'from', 17000, 'in_stock', false],
                ['Profilé pour porte battante', 'Montant renforcé pour porte à un ou deux vantaux, barre de 6 m.', 'bar', 'from', 24000, 'on_order', false],
                ['Tube rectangulaire en aluminium', 'Pour cloisons, cadres et habillages, barre de 6 m.', 'bar', 'from', 14000, 'in_stock', false],
                ['Cornière en aluminium', 'Profil en L pour finitions et assemblages, barre de 6 m.', 'bar', 'from', 7000, 'in_stock', false],
            ]],
            ['Vitrages et miroirs', 'Verre au m², à découper aux dimensions demandées.', ['vitrerie-et-facades-vitrees', 'menuiserie-aluminium'], [
                ['Verre clair 4 mm', 'Vitrage simple et transparent pour fenêtres.', 'm2', 'fixed', 11200, 'in_stock', true],
                ['Verre clair 6 mm', 'Plus rigide, pour grandes fenêtres et vitrines.', 'm2', 'from', 18000, 'in_stock', false],
                ['Verre imprimé', 'Laisse passer la lumière et protège des regards.', 'm2', 'from', 13000, 'in_stock', false],
                ['Verre trempé', 'Verre de sécurité fabriqué aux dimensions finales, non recoupable.', 'm2', 'on_request', null, 'on_order', false],
                ['Verre feuilleté', 'Deux verres collés par un film, qui retient les morceaux en cas de casse.', 'm2', 'on_request', null, 'on_order', false],
                ['Miroir 4 mm', 'Miroir argenté, à découper sur mesure.', 'm2', 'from', 17000, 'in_stock', false],
            ]],
            ['Accessoires de menuiserie', 'Pièces de rechange et de montage pour portes et fenêtres.', ['menuiserie-aluminium', 'menuiserie-metallique'], [
                ['Roulette pour fenêtre coulissante', 'Galet à roulement, réglable en hauteur.', 'piece', 'fixed', 1000, 'in_stock', true],
                ['Paumelle pour porte en aluminium', 'Charnière à deux lames, à visser.', 'piece', 'fixed', 3500, 'in_stock', false],
                ['Serrure à cylindre', 'Pour porte battante, livrée avec ses clés.', 'piece', 'fixed', 13000, 'in_stock', true],
                ['Cylindre de serrure', 'Pièce de remplacement, avec clés.', 'piece', 'fixed', 4500, 'in_stock', false],
                ['Poignée pour porte battante', 'Paire de poignées avec plaques.', 'piece', 'fixed', 8000, 'in_stock', false],
                ['Fermeture à crochet pour coulissant', 'Verrouille un vantail de fenêtre coulissante.', 'piece', 'fixed', 2500, 'on_order', false],
            ]],
            ['Fixation et étanchéité', 'Joints, silicone et visserie pour la pose.', ['menuiserie-aluminium', 'vitrerie-et-facades-vitrees'], [
                ['Silicone transparent', 'Étanchéité entre le verre, l\'aluminium et la maçonnerie.', 'cartridge', 'fixed', 2500, 'in_stock', false],
                ['Joint de vitrage en caoutchouc', 'Maintient le verre dans son profilé.', 'metre', 'fixed', 300, 'in_stock', false],
                ['Joint brosse pour coulissant', 'Limite l\'air et la poussière entre les vantaux.', 'metre', 'fixed', 200, 'in_stock', false],
                ['Vis autoforeuses', 'Boîte de 100 vis pour profilés métalliques.', 'box', 'from', 3000, 'in_stock', false],
                ['Rivets en aluminium', 'Boîte de 100 rivets à tirer.', 'box', 'from', 2500, 'in_stock', false],
            ]],
        ];
    }
}
