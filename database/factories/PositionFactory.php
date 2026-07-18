<?php

namespace Database\Factories;

use App\Models\Position;
use Illuminate\Database\Eloquent\Factories\Factory;

class PositionFactory extends Factory
{
    protected $model = Position::class;

    public function definition(): array
    {
        return [
            'nama' => fake()->unique()->jobTitle(),
            'deskripsi' => fake()->sentence(6),
        ];
    }
}
