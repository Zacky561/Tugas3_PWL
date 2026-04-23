<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Book>
 */
class BookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'author' => fake()->name(),
            'year' => fake()->year(),
            'publisher' => fake()->company(),
            'city' => fake()->city(),
            'cover' => fake()->imageUrl(300, 400, 'book'),
            'category_id' => fake()->numberBetween(1, 15),
            'bookshelf_id' => fake()->numberBetween(1, 5),
        ];
    }
}
