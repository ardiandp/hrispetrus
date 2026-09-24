<?php

namespace Tests\Feature;

use App\Models\MeetingRoom;
use App\Models\MeetingRoomBooking;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class MeetingRoomFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);
    }

    private function createEmployee(): User
    {
        return User::factory()->withRole('employee')->create();
    }

    private function createGa(): User
    {
        return User::factory()->withRole('ga')->create();
    }

    private function today(): string
    {
        return Carbon::today()->format('Y-m-d');
    }

    public function test_employee_can_view_meeting_room_page(): void
    {
        $room = MeetingRoom::factory()->create();

        $this->actingAs($this->createEmployee())
            ->get(route('meeting-room.index'))
            ->assertOk()
            ->assertSee($room->name);
    }

    public function test_employee_can_book_room(): void
    {
        $room = MeetingRoom::factory()->create();

        $this->actingAs($this->createEmployee())
            ->post(route('meeting-room.book'), [
                'meeting_room_id' => $room->id,
                'title' => 'Rapat Mingguan',
                'meeting_date' => $this->today(),
                'start_time' => '09:00',
                'end_time' => '10:00',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('meeting_room_bookings', [
            'meeting_room_id' => $room->id,
            'title' => 'Rapat Mingguan',
            'meeting_date' => $this->today(),
            'status' => 'booked',
        ]);
    }

    public function test_conflicting_booking_is_rejected(): void
    {
        $room = MeetingRoom::factory()->create();
        MeetingRoomBooking::factory()->create([
            'meeting_room_id' => $room->id,
            'meeting_date' => $this->today(),
            'start_time' => '09:00',
            'end_time' => '10:00',
        ]);

        $this->actingAs($this->createEmployee())
            ->post(route('meeting-room.book'), [
                'meeting_room_id' => $room->id,
                'title' => 'Rapat Bentrok',
                'meeting_date' => $this->today(),
                'start_time' => '09:30',
                'end_time' => '11:00',
            ])
            ->assertSessionHasErrors('meeting_room_id');

        $this->assertDatabaseCount('meeting_room_bookings', 1);
    }

    public function test_non_overlapping_booking_same_room_is_allowed(): void
    {
        $room = MeetingRoom::factory()->create();
        MeetingRoomBooking::factory()->create([
            'meeting_room_id' => $room->id,
            'meeting_date' => $this->today(),
            'start_time' => '09:00',
            'end_time' => '10:00',
        ]);

        $this->actingAs($this->createEmployee())
            ->post(route('meeting-room.book'), [
                'meeting_room_id' => $room->id,
                'title' => 'Rapat Sore',
                'meeting_date' => $this->today(),
                'start_time' => '13:00',
                'end_time' => '14:00',
            ])
            ->assertRedirect();

        $this->assertDatabaseCount('meeting_room_bookings', 2);
    }

    public function test_end_time_must_be_after_start_time(): void
    {
        $room = MeetingRoom::factory()->create();

        $this->actingAs($this->createEmployee())
            ->post(route('meeting-room.book'), [
                'meeting_room_id' => $room->id,
                'title' => 'Rapat Keliru',
                'meeting_date' => $this->today(),
                'start_time' => '10:00',
                'end_time' => '09:00',
            ])
            ->assertSessionHasErrors('end_time');
    }

    public function test_past_booking_date_is_rejected(): void
    {
        $room = MeetingRoom::factory()->create();

        $this->actingAs($this->createEmployee())
            ->post(route('meeting-room.book'), [
                'meeting_room_id' => $room->id,
                'title' => 'Rapat Kemarin',
                'meeting_date' => Carbon::yesterday()->format('Y-m-d'),
                'start_time' => '09:00',
                'end_time' => '10:00',
            ])
            ->assertSessionHasErrors('meeting_date');
    }

    public function test_employee_can_cancel_own_booking(): void
    {
        $user = $this->createEmployee();
        $booking = MeetingRoomBooking::factory()->create([
            'booked_by' => $user->id,
        ]);

        $this->actingAs($user)
            ->post(route('meeting-room.cancel', $booking))
            ->assertRedirect();

        $this->assertDatabaseHas('meeting_room_bookings', [
            'id' => $booking->id,
            'status' => 'cancelled',
        ]);
    }

    public function test_employee_cannot_cancel_others_booking(): void
    {
        $booking = MeetingRoomBooking::factory()->create();

        $this->actingAs($this->createEmployee())
            ->post(route('meeting-room.cancel', $booking))
            ->assertForbidden();
    }

    public function test_employee_cannot_access_management_page(): void
    {
        $this->actingAs($this->createEmployee())
            ->get(route('meeting-room.admin.index'))
            ->assertForbidden();
    }

    public function test_ga_can_add_room(): void
    {
        $this->actingAs($this->createGa())
            ->post(route('meeting-room.admin.rooms.store'), [
                'name' => 'Ruang Inovasi',
                'location' => 'Lantai 2',
                'capacity' => 10,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('meeting_rooms', [
            'name' => 'Ruang Inovasi',
            'capacity' => 10,
        ]);
    }

    public function test_employee_cannot_add_room(): void
    {
        $this->actingAs($this->createEmployee())
            ->post(route('meeting-room.admin.rooms.store'), [
                'name' => 'Ruang Curang',
            ])
            ->assertForbidden();
    }

    public function test_ga_can_cancel_any_booking(): void
    {
        $employee = $this->createEmployee();
        $booking = MeetingRoomBooking::factory()->create(['booked_by' => $employee->id]);

        $this->actingAs($this->createGa())
            ->post(route('meeting-room.admin.cancel', $booking))
            ->assertRedirect();

        $this->assertDatabaseHas('meeting_room_bookings', [
            'id' => $booking->id,
            'status' => 'cancelled',
        ]);
    }
}
