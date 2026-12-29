<?php

/* Appelé par installer.sh : remplit une base vide avec le contenu préparé, sans jamais remplacer un contenu existant. */

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\DB;

require __DIR__.'/vendor/autoload.php';
(require __DIR__.'/bootstrap/app.php')->make(Kernel::class)->bootstrap();

if (DB::table('services')->exists()) {
    echo "Le contenu est déjà présent, il n'est pas modifié.\n";
    exit(0);
}

DB::statement('SET FOREIGN_KEY_CHECKS=0');
DB::transaction(function (): void {
    foreach (new SplFileObject(__DIR__.'/contenu.sql') as $line) {
        if (trim($line) !== '') {
            DB::unprepared($line);
        }
    }
});
DB::statement('SET FOREIGN_KEY_CHECKS=1');

echo DB::table('services')->count().' prestations, '.DB::table('products')->count().' articles et '.DB::table('projects')->count()." réalisations copiés.\n";
