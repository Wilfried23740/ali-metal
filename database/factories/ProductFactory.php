<?php

namespace Database\Factories;

use App\Enums\Availability;
use App\Enums\PriceType;
use App\Enums\ProductUnit;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Product> */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'product_category_id' => ProductCategory::factory(),
            'name' => fake()->unique()->words(3, true),
            'summary' => fake()->sentence(),
            'unit' => ProductUnit::Piece,
            'price_type' => PriceType::Fixed,
            'price' => 1000,
            'availability' => Availability::InStock,
            'is_published' => true,
        ];
    }

    public function draft(): static
    {
        return $this->state(['is_published' => false]);
    }

    public function onRequest(): static
    {
        return $this->state(['price_type' => PriceType::OnRequest, 'price' => null]);
    }
}
