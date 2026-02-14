<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'start_date',
        'end_date',
        'location',
        'price',
        'max_participants',
        'image',
        'status',
        'creator_id',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'price' => 'decimal:2',
    ];

    /**
     * Get the creator of the event.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    /**
     * Get the reservations for this event.
     */
    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    /**
     * Get the number of reserved tickets.
     */
    public function getReservedTicketsAttribute()
    {
        return $this->reservations()->where('status', '!=', 'cancelled')->sum('quantity');
    }

    /**
     * Check if event has available spots.
     */
    public function hasAvailableSpots()
    {
        if (!$this->max_participants) {
            return true;
        }
        return $this->reserved_tickets < $this->max_participants;
    }

    /**
     * Get available spots count.
     */
    public function getAvailableSpotsAttribute()
    {
        if (!$this->max_participants) {
            return null; // Unlimited
        }
        return max(0, $this->max_participants - $this->reserved_tickets);
    }
}
