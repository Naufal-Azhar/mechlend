<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Borrowing>
 */
class BorrowingFactory extends Factory
{
    public function definition(): array
    {
        static $studentIds;
        if (!$studentIds) {
            $studentIds = \App\Models\User::where('role', 'student')->pluck('id')->toArray();
        }

        return [
            'user_id' => empty($studentIds) ? null : fake()->randomElement($studentIds),
            'borrow_date' => fake()->date(),
            'return_date' => fake()->date(),
            'status' => fake()->randomElement(['pending', 'approved', 'returned']),
            'notes' => fake()->sentence(),
        ];
    }
}
