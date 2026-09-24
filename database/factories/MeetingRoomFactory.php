<?php

namespace Database\Factories;

use App\Models\MeetingRoom;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MeetingRoom>
 */
class MeetingRoomFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->randomElement(['Aula Utama', 'Ruang Rapat 1', 'Ruang Rapat 2', 'Ruang Meeting LT.2']),
            'location' => fake()->randomElement(['Lantai 1', 'Lantai 2', 'Lantai 3']),
            'capacity' => fake()->numberBetween(2, 30),
            'description' => fake()->sentence(),
            'created_by' => User::factory(),
        ];
    }
}
