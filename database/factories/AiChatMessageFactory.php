<?php

namespace Database\Factories;

use App\Models\AiChatMessage;
use App\Models\AiChatSession;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AiChatMessage>
 */
class AiChatMessageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'session_id' => AiChatSession::factory(),
            'role' => 'user',
            'content' => fake()->paragraph(3),
            'token_usage' => fake()->numberBetween(20, 500),
        ];
    }
}
