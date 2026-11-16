<?php

namespace Database\Factories;

use App\Models\Feedback;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Feedback>
 */
class FeedbackFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama' => fake('id_ID')->name(),
            'email' => fake()->boolean(70) ? fake()->safeEmail() : null,
            'pesan' => fake('id_ID')->paragraph(2),
        ];
    }
}
