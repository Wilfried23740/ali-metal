<?php

namespace App\Console\Commands;

use App\Services\DemoContent;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('ali:remove-demo {--force : Ne pas demander de confirmation}')]
#[Description('Supprime les réalisations, les articles et les images de démonstration, sans toucher aux contenus réels')]
class RemoveDemoContent extends Command
{
    public function handle(DemoContent $demo): int
    {
        if (! $this->option('force') && ! $this->confirm('Supprimer définitivement tous les contenus de démonstration ?')) {
            $this->info('Rien n\'a été supprimé.');

            return self::SUCCESS;
        }

        $removed = $demo->remove();
        $this->info("Réalisations supprimées : {$removed['projects']}. Articles supprimés : {$removed['products']}. Images retirées : {$removed['images']}.");

        return self::SUCCESS;
    }
}
