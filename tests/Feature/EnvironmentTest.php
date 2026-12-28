<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class EnvironmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_responds(): void
    {
        $this->get('/')->assertOk()->assertSee('ALI METAL')->assertSee('lang="fr"', false);
    }

    public function test_tests_never_use_the_development_database(): void
    {
        $this->assertSame('mysql', DB::connection()->getDriverName());
        $this->assertSame('ali_metal_test', DB::connection()->getDatabaseName());
    }

    public function test_tables_use_innodb_so_foreign_keys_are_enforced(): void
    {
        $engines = DB::table('information_schema.tables')
            ->where('table_schema', DB::connection()->getDatabaseName())
            ->selectRaw('DISTINCT engine AS engine_name')
            ->pluck('engine_name')->all();

        $this->assertSame(['InnoDB'], $engines);
    }

    public function test_pages_forbid_inline_and_external_scripts(): void
    {
        foreach (['/', '/admin/connexion', '/inexistant'] as $url) {
            $response = $this->get($url);
            $this->assertStringContainsString("script-src 'self' 'unsafe-eval';", $response->headers->get('Content-Security-Policy'));
            // Seules les données structurées, non exécutées, sont en ligne.
            $this->assertDoesNotMatchRegularExpression('#<script(?![^>]*(src=|ld\+json))|\son(click|load|error)=#i', $response->getContent());
        }
    }

    public function test_validation_messages_are_in_french(): void
    {
        $message = Validator::make([], ['email' => 'required'])->errors()->first('email');

        $this->assertSame('Le champ email est obligatoire.', $message);
    }
}
