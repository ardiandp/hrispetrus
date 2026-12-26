<?php

namespace Tests\Feature;

use App\Models\MeetingRoom;
use App\Models\MeetingRoomBooking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MeetingRoomTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    /** @test */
    public function staff_can_book_meeting_room()
    {
        $room = MeetingRoom::factory()->create(['capacity' => 10]);
        $user = User::factory()->create();

        $this->actingAs($user);

        $response = $this->post('/meeting-room/book', [
            'room_id' => $room->id,
            'date' => now()->addDay()->format('Y-m-d'),
            'start_time' => '09:00',
            'end_time' => '10:00',
            'purpose' => 'Meeting timtim',
        ]);

        $this->assertDatabaseHas('meeting_room_bookings', [
            'room_id' => $room->id,
            'user_id' => $user->id,
            'status' => 'confirmed',
        ]);

        $response->assertSessionHas('success');
    }

    /** @test */
    public function meeting_room_cannot_be_booked_same_time()
    {
        $room = MeetingRoom::factory()->create(['capacity' => 10]);

        // First booking
        $user1 = User::factory()->create();
        $this->actingAs($user1);
        $this->post('/meeting-room/book', [
            'room_id' => $room->id,
            'date' => now()->addDay()->format('Y-m-d'),
            'start_time' => '09:00',
            'end_time' => '10:00',
            'purpose' => 'Meeting pertama',
        ]);

        // Second booking attempt same time
        $user2 = User::factory()->create();
        $this->actingAs($user2);

        $response = $this->post('/meeting-room/book', [
            'room_id' => $room->id,
            'date' => now()->addDay()->format('Y-m-d'),
            'start_time' => '09:00',
            'end_time' => '10:00',
            'purpose' => 'Meeting kedua',
        ]);

        $this->assertStatus(422); // Should reject due to conflict
    }

    /** @test */
    public function admin_can_cancel_booking()
    {
        $room = MeetingRoom::factory()->create(['capacity' => 10]);
        $user = User::factory()->create();

        $booking = MeetingRoomBooking::factory()->create([
            'room_id' => $room->id,
            'user_id' => $user->id,
        ]);

        $admin = User::factory()->create(['role_id' => 1]); // Super admin
        $this->actingAs($admin);

        $response = $this->post('/meeting-room/admin-cancel-booking', ['booking_id' => $booking->id]);

        $booking->refresh();
        $booking->status->shouldBe('cancelled');

        $response->assertSessionHas('success');
    }

    /** @test */
    public function manager_can_view_their_department_bookings()
    {
        $manager = User::factory()->create(['role_id' => 3]); // Manager
        $this->actingAs($manager);

        $response = $this->get('/meeting-room/admin');

        $response->assertStatus(200);
    }
}