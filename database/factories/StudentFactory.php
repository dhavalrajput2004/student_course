<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class StudentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'er_number' => 'ER' . fake()->unique()->numberBetween(10000, 99999),
            'student_image' => null,
            'address' => fake()->address(),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
