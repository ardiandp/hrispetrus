<?php

namespace App\Http\Controllers\GA;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMeetingRoomRequest;
use App\Models\MeetingRoom;
use App\Models\MeetingRoomBooking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class MeetingRoomController extends Controller
{
    /**
     * Show the meeting room management page.
     */
    public function adminIndex(): View
    {
        $rooms = MeetingRoom::query()
            ->withCount(['activeBookings' => fn ($query) => $query->where('meeting_date', '>=', Carbon::today())])
            ->orderBy('name')
            ->get();

        $bookings = MeetingRoomBooking::query()
            ->with(['room', 'booker'])
            ->where('meeting_date', '>=', Carbon::today())
            ->orderBy('meeting_date')
            ->orderBy('start_time')
            ->limit(50)
            ->get();

        return view('meeting-room.admin_index', compact('rooms', 'bookings'));
    }

    /**
     * Store a newly created meeting room.
     */
    public function storeRoom(StoreMeetingRoomRequest $request): RedirectResponse
    {
        MeetingRoom::query()->create([...$request->validated(), 'created_by' => $request->user()->id]);

        return redirect()->route('meeting-room.admin.index')->with('success', 'Ruangan berhasil ditambahkan.');
    }

    /**
     * Delete a meeting room.
     */
    public function destroyRoom(MeetingRoom $room): RedirectResponse
    {
        $room->delete();

        return redirect()->route('meeting-room.admin.index')->with('success', 'Ruangan dihapus.');
    }

    /**
     * Cancel any booking from the management page.
     */
    public function adminCancelBooking(MeetingRoomBooking $booking): RedirectResponse
    {
        if ($booking->status === 'cancelled') {
            return back()->with('error', 'Pemesanan sudah dibatalkan.');
        }

        $booking->update(['status' => 'cancelled']);

        return redirect()->route('meeting-room.admin.index')->with('success', 'Pemesanan dibatalkan.');
    }
}
