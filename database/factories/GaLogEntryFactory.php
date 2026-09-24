<?php

namespace Database\Factories;

use App\Enums\GaDocumentType;
use App\Models\GaLogEntry;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GaLogEntry>
 */
class GaLogEntryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'document_number' => null,
            'document_type' => fake()->randomElement(GaDocumentType::cases()),
            'subject' => fake()->sentence(4),
            'related_party' => fake()->company(),
            'entry_date' => fake()->dateTimeBetween('-1 year', 'now'),
            'notes' => fake()->sentence(),
            'attachment_path' => null,
            'created_by' => User::factory(),
        ];
    }
}
