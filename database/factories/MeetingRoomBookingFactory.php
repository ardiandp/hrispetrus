<?php

namespace Database\Factories;

use App\Models\MeetingRoom;
use App\Models\MeetingRoomBooking;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MeetingRoomBooking>
 */
class MeetingRoomBookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'meeting_room_id' => MeetingRoom::factory(),
            'title' => fake()->sentence(3),
            'meeting_date' => fake()->dateTimeBetween('today', '+2 weeks'),
            'start_time' => fake()->randomElement(['09:00', '10:00', '13:00', '15:00']),
            'end_time' => '17:00',
            'booked_by' => User::factory(),
            'notes' => fake()->sentence(),
        ];
    }
}
