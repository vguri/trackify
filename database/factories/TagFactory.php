<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TagFactory extends Factory
{
    private static array $colors = [
        '#10b981', '#3b82f6', '#f59e0b', '#ef4444',
        '#f97316', '#ec4899', '#06b6d4', '#84cc16',
    ];

    public function definition(): array
    {
        return [
            'name'  => $this->faker->unique()->word(),
            'color' => $this->faker->randomElement(self::$colors),
        ];
    }
}
