<?php

namespace Database\Factories;

use App\Models\Division;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Division>
 */
class DivisionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->city().' Division';

        return [
            'name' => $name,
            'code' => strtoupper(Str::limit(str_replace(' ', '', $name), 5, '')).'-'.fake()->unique()->numerify('###'),
            'description' => fake()->sentence(),
        ];
    }
}
