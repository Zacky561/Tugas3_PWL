<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = [
            'Fiction',
            'Non-Fiction',
            'Science',
            'History',
            'Biography',
            'Technology',
            'Education',
            'Arts',
            'Business',
            'Self-Help',
            'Romance',
            'Mystery',
            'Science Fiction',
            'Fantasy',
            'Programming'
        ];

        return [
            'category' => fake()->unique()->randomElement($categories),
        ];
    }
}
