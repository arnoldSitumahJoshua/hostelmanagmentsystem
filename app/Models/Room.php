<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'block_id',
        'room_number',
        'capacity',
        'number_of_chairs',
        'number_of_desks',
        'number_of_keys',
        'track_furniture',
        'current_occupants',
        'floor',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'track_furniture' => 'boolean',
        'capacity' => 'integer',
        'current_occupants' => 'integer',
        'number_of_chairs' => 'integer',
        'number_of_desks' => 'integer',
        'number_of_keys' => 'integer',
    ];

    /**
     * Get the block that owns the room
     */
    public function block()
    {
        return $this->belongsTo(Block::class);
    }

    /**
     * Get the bookings for this room
     */
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Get current active bookings (students currently in the room)
     */
    public function activeBookings()
    {
        return $this->bookings()
            ->whereIn('status', ['confirmed', 'approved'])
            ->with('user');
    }

    /**
     * Get all students currently in this room (with active bookings)
     */
    public function getCurrentOccupantsListAttribute()
    {
        return $this->activeBookings()
            ->get()
            ->pluck('user')
            ->map(function ($user, $index) {
                return (object)[
                    'bed_number' => $index + 1,
                    'name' => $user->name,
                    'registration_number' => $user->registration_number,
                    'avatar' => $user->avatar,
                    'gender' => $user->gender,
                ];
            });
    }

    /**
     * Get available beds in this room with numbers
     */
    public function getAvailableBedsListAttribute()
    {
        $occupied = $this->activeBookings()->count();

        $available = [];
        for ($i = $occupied + 1; $i <= $this->capacity; $i++) {
            $available[] = (object)[
                'bed_number' => $i,
                'available' => true,
            ];
        }

        return $available;
    }

    /**
     * Get all beds (occupied and available) with details
     */
    public function getAllBedsAttribute()
    {
        $occupants = $this->current_occupants_list;
        $availableBeds = $this->available_beds_list;

        return collect($occupants)
            ->merge(collect($availableBeds))
            ->sortBy('bed_number');
    }

    /**
     * Check if furniture tracking is enabled and has items
     */
    public function hasFurniture()
    {
        return $this->track_furniture && (
            $this->number_of_chairs > 0 ||
            $this->number_of_desks > 0 ||
            $this->number_of_keys > 0
        );
    }

    /**
     * Get furniture summary as array
     */
    public function getFurnitureSummaryAttribute()
    {
        if (!$this->track_furniture) {
            return [];
        }

        return [
            'chairs' => $this->number_of_chairs,
            'desks' => $this->number_of_desks,
            'keys' => $this->number_of_keys,
        ];
    }

    // Accessor for beds left
    public function getBedsLeftAttribute()
    {
        return max(0, $this->capacity - $this->current_occupants);
    }

    // Accessor for status
    public function getStatusAttribute()
    {
        if ($this->beds_left == 0) {
            return 'full';
        } elseif ($this->beds_left < $this->capacity / 2) {
            return 'limited';
        }
        return 'available';
    }

    // Get block name (for backward compatibility)
    public function getBlockNameAttribute()
    {
        return $this->block ? $this->block->name : ($this->building ?? 'N/A');
    }

    // Get block code (for backward compatibility)
    public function getBlockCodeAttribute()
    {
        return $this->block ? $this->block->code : ($this->building ?? 'N/A');
    }

    // Check if room is available
    public function isAvailable()
    {
        return $this->is_active && $this->beds_left > 0;
    }

    // Increment occupants
    public function incrementOccupants()
    {
        if ($this->current_occupants < $this->capacity) {
            $this->increment('current_occupants');
            return true;
        }
        return false;
    }

    // Decrement occupants
    public function decrementOccupants()
    {
        if ($this->current_occupants > 0) {
            $this->decrement('current_occupants');
            return true;
        }
        return false;
    }

    // Scope for available rooms
    public function scopeAvailable($query)
    {
        return $query->where('is_active', true)
            ->whereColumn('current_occupants', '<', 'capacity');
    }

    // Scope for full rooms
    public function scopeFull($query)
    {
        return $query->whereColumn('current_occupants', '=', 'capacity');
    }

    // Scope for rooms with furniture tracking enabled
    public function scopeWithFurniture($query)
    {
        return $query->where('track_furniture', true);
    }

    // Scope for rooms in a specific block
    public function scopeInBlock($query, $blockId)
    {
        return $query->where('block_id', $blockId);
    }
}
