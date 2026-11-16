<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'produk' => ucwords(fake('id_ID')->unique()->words(3, true)),
            'deskripsi' => Str::limit(fake('id_ID')->paragraph(3), 250, ''),
            'harga' => fake()->numberBetween(10, 300),
            'status' => fake()->randomElement(['ada', 'hampir_habis', 'habis']),
            'tokopedia_url' => 'https://www.tokopedia.com/naturally55/'.fake()->slug(3),
            'kategori_id' => Category::factory(),
        ];
    }

    public function tersedia(): static
    {
        return $this->state(fn () => ['status' => 'ada']);
    }

    public function habis(): static
    {
        return $this->state(fn () => ['status' => 'habis']);
    }
}
