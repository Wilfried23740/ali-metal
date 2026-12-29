<?php

namespace Tests\Feature;

use App\Services\SettingsRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use Tests\TestCase;

class SettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_details_are_empty_until_provided(): void
    {
        $settings = app(SettingsRepository::class);

        foreach (['phone', 'whatsapp', 'email', 'address'] as $key) {
            $this->assertNull($settings->get($key));
        }
        $this->assertSame('ALI METALU', $settings->get('name'));
    }

    public function test_values_are_saved_cached_and_refreshed(): void
    {
        $settings = app(SettingsRepository::class);
        $settings->set(['city' => 'Douala']);
        $this->assertSame('Douala', $settings->get('city'));

        DB::enableQueryLog();
        $settings->get('city');
        $this->assertSame([], DB::getQueryLog());

        $settings->set(['city' => '']);
        $this->assertNull($settings->get('city'));
    }

    public function test_unknown_keys_are_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);
        app(SettingsRepository::class)->set(['inconnu' => 'x']);
    }
}
