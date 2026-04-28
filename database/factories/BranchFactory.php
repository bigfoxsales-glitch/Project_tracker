<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class BranchFactory extends Factory
{
    protected $model = \App\Domain\Branches\Models\Branch::class;

    public function definition(): array
    {
        return ['name' => fake()->city().' Branch', 'code' => fake()->unique()->bothify('BR-###'), 'country' => 'India', 'is_active' => true];
    }
}
