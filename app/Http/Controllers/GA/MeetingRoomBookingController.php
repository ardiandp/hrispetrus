<?php

namespace App\Http\Controllers\GA;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMeetingRoomBookingRequest;
use App\Models\MeetingRoom;
use App\Models\MeetingRoomBooking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class MeetingRoomBookingController extends Controller
{
    /**
     * Show the meeting room booking page for employees.
     */
    public function index(): View
    {
        $rooms = MeetingRoom::query()
            ->with(['bookings' => fn ($query) => $query
                ->where('status', 'booked')
                ->where('meeting_date', '>=', Carbon::today())
                ->orderBy('meeting_date')
                ->orderBy('start_time')
                ->limit(5)])
            ->orderBy('name')
            ->get();

        $myBookings = MeetingRoomBooking::query()
            ->with('room')
            ->where('booked_by', auth()->id())
            ->where('meeting_date', '>=', Carbon::today())
            ->orderBy('meeting_date')
            ->orderBy('start_time')
            ->get();

        return view('meeting-room.index', compact('rooms', 'myBookings'));
    }

    /**
     * Store a meeting room booking with conflict detection.
     */
    public function store(StoreMeetingRoomBookingRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $start = Carbon::parse($data['start_time']);
        $end = Carbon::parse($data['end_time']);

        if ($end->lte($start)) {
            throw ValidationException::withMessages([
                'end_time' => 'Waktu selesai harus setelah waktu mulai.',
            ]);
        }

        $conflict = MeetingRoomBooking::query()
            ->where('meeting_room_id', $data['meeting_room_id'])
            ->where('status', 'booked')
            ->where('meeting_date', $data['meeting_date'])
            ->where('start_time', '<', $data['end_time'])
            ->where('end_time', '>', $data['start_time'])
            ->exists();

        if ($conflict) {
            throw ValidationException::withMessages([
                'meeting_room_id' => 'Ruangan sudah dipesan pada waktu tersebut. Silakan pilih waktu atau ruangan lain.',
            ]);
        }

        MeetingRoomBooking::query()->create([
            ...$data,
            'status' => 'booked',
            'booked_by' => $request->user()->id,
        ]);

        return redirect()->route('meeting-room.index')->with('success', 'Ruangan berhasil dipesan.');
    }

    /**
     * Cancel the authenticated user's own booking.
     */
    public function cancel(MeetingRoomBooking $booking): RedirectResponse
    {
        abort_unless($booking->booked_by === auth()->id(), 403);

        if ($booking->status === 'cancelled') {
            return back()->with('error', 'Pemesanan sudah dibatalkan.');
        }

        $booking->update(['status' => 'cancelled']);

        return back()->with('success', 'Pemesanan dibatalkan.');
    }
}
