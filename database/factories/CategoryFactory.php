<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kategori' => ucwords(fake('id_ID')->unique()->words(2, true)),
            'deskripsi' => fake('id_ID')->sentence(8),
        ];
    }
}
