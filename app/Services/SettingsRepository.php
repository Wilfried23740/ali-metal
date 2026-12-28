<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

/** Paramètres de l'entreprise, mis en cache. Les clés autorisées sont dans config/company.php. */
class SettingsRepository
{
    private const CACHE_KEY = 'company-settings';

    /** @return array<string, string|null> */
    public function all(): array
    {
        $stored = Cache::rememberForever(self::CACHE_KEY, fn () => Setting::query()->pluck('value', 'key')->all());

        return array_replace(config('company'), array_intersect_key($stored, config('company')));
    }

    public function get(string $key): ?string
    {
        $this->ensureKnown($key);

        return $this->all()[$key];
    }

    /** @param array<string, string|null> $values Une valeur vide masque l'information. */
    public function set(array $values): void
    {
        array_map($this->ensureKnown(...), array_keys($values));

        DB::transaction(function () use ($values): void {
            foreach ($values as $key => $value) {
                Setting::query()->updateOrCreate(['key' => $key], ['value' => $value === '' ? null : $value]);
            }
        });

        Cache::forget(self::CACHE_KEY);
    }

    private function ensureKnown(string $key): void
    {
        if (! array_key_exists($key, config('company'))) {
            throw new InvalidArgumentException("Paramètre inconnu : $key");
        }
    }
}
