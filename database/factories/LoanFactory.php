<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Loan>
 */
class LoanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $loanDate = fake()->dateTimeBetween('-6 months', 'now');
        $returnDate = fake()->optional(0.7)->dateTimeBetween($loanDate, 'now');

        return [
            'user_npm' => User::inRandomOrder()->first()->npm ?? '552012101',
            'loan_date' => $loanDate,
            'return_at' => $returnDate,
        ];
    }
}
