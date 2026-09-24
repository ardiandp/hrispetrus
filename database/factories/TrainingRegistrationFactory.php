<?php

namespace Database\Factories;

use App\Enums\TrainingRegistrationStatus;
use App\Models\Employee;
use App\Models\Training;
use App\Models\TrainingRegistration;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TrainingRegistration>
 */
class TrainingRegistrationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'training_id' => Training::factory(),
            'employee_id' => Employee::factory(),
            'status' => TrainingRegistrationStatus::Registered,
            'certificate_path' => null,
            'registered_by' => User::factory(),
        ];
    }
}
