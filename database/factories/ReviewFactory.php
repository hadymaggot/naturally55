<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Review>
 */
class ReviewFactory extends Factory
{
    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'nama' => fake('id_ID')->firstName(),
            'rating' => fake()->numberBetween(3, 5),
            'komentar' => fake('id_ID')->sentence(12),
        ];
    }
}
