<?php

namespace Database\Factories;

use App\Models\LoanDetail;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ReturnRecord>
 */
class ReturnRecordFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'loan_detail_id' => LoanDetail::inRandomOrder()->first()->id ?? 1,
            'charge' => fake()->boolean(30),
            'amount' => fake()->numberBetween(0, 100000),
        ];
    }
}
