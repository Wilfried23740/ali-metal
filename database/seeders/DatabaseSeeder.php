<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Aucun compte n'est créé ici : l'administrateur passe par une commande dédiée.
     */
    public function run(): void
    {
        $this->call(ServiceSeeder::class);

        // En production, la démonstration doit être demandée explicitement :
        // php artisan db:seed --class=DemoSeeder
        if (! app()->isProduction()) {
            $this->call(DemoSeeder::class);
        }
    }
}
