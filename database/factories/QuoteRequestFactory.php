<?php

namespace Database\Factories;

use App\Models\QuoteRequest;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<QuoteRequest> */
class QuoteRequestFactory extends Factory
{
    public function definition(): array
    {
        return [
            'full_name' => fake()->name(),
            'phone' => '000000000',
            'email' => fake()->safeEmail(),
            'city' => fake()->city(),
            'description' => fake()->paragraph(),
        ];
    }
}
