<?php

namespace App\Models;

use Database\Factories\MeetingRoomFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'location', 'capacity', 'description', 'created_by'])]
class MeetingRoom extends Model
{
    /** @use HasFactory<MeetingRoomFactory> */
    use HasFactory;

    /**
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * @return HasMany<MeetingRoomBooking, $this>
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(MeetingRoomBooking::class);
    }

    /**
     * @return HasMany<MeetingRoomBooking, $this>
     */
    public function activeBookings(): HasMany
    {
        return $this->bookings()->where('status', 'booked');
    }
}
