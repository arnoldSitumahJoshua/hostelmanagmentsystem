<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Block extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'code',
        'description',
        'total_floors',
        'rooms_per_floor',
        'status',
        'gender_type',
        'location',
        'order',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'total_floors' => 'integer',
        'rooms_per_floor' => 'integer',
        'order' => 'integer',
        'status' => 'string',
        'gender_type' => 'string',
    ];

    /**
     * Get the rooms for this block
     */
    public function rooms()
    {
        return $this->hasMany(Room::class);
    }

    /**
     * Get active rooms in this block
     */
    public function activeRooms()
    {
        return $this->rooms()->where('is_active', true);
    }

    /**
     * Get available rooms in this block (not full)
     */
    public function availableRooms()
    {
        return $this->rooms()
            ->where('is_active', true)
            ->whereColumn('current_occupants', '<', 'capacity');
    }

    /**
     * Get full rooms in this block
     */
    public function fullRooms()
    {
        return $this->rooms()
            ->whereColumn('current_occupants', '=', 'capacity');
    }

    /**
     * Get active rooms count
     */
    public function getActiveRoomsCountAttribute()
    {
        return $this->activeRooms()->count();
    }

    /**
     * Get total rooms count
     */
    public function getTotalRoomsCountAttribute()
    {
        return $this->rooms()->count();
    }

    /**
     * Get total capacity across all rooms in this block
     */
    public function getTotalCapacityAttribute()
    {
        return $this->rooms()->sum('capacity');
    }

    /**
     * Get current occupants across all rooms in this block
     */
    public function getCurrentOccupantsAttribute()
    {
        return $this->rooms()->sum('current_occupants');
    }

    /**
     * Get available beds in this block
     */
    public function getAvailableBedsAttribute()
    {
        return $this->total_capacity - $this->current_occupants;
    }

    /**
     * Get occupancy percentage
     */
    public function getOccupancyPercentageAttribute()
    {
        if ($this->total_capacity == 0) {
            return 0;
        }
        return round(($this->current_occupants / $this->total_capacity) * 100, 2);
    }

    /**
     * Get formatted gender type for display
     */
    public function getGenderTypeLabelAttribute()
    {
        return match ($this->gender_type) {
            'male' => '<span class="badge bg-info">Male Only</span>',
            'female' => '<span class="badge bg-success">Female Only</span>',
            'mixed' => '<span class="badge bg-secondary">Mixed</span>',
            default => '<span class="badge bg-light">Not Set</span>',
        };
    }

    /**
     * Get formatted status for display
     */
    public function getStatusLabelAttribute()
    {
        return match ($this->status) {
            'active' => '<span class="badge bg-success">Active</span>',
            'inactive' => '<span class="badge bg-secondary">Inactive</span>',
            'maintenance' => '<span class="badge bg-warning">Maintenance</span>',
            default => '<span class="badge bg-light">Unknown</span>',
        };
    }

    /**
     * Check if block is active
     */
    public function isActive()
    {
        return $this->status === 'active';
    }

    /**
     * Check if block is available for a specific gender
     */
    public function isAvailableForGender($gender)
    {
        if ($this->status !== 'active') {
            return false;
        }

        return match ($gender) {
            'male' => in_array($this->gender_type, ['male', 'mixed']),
            'female' => in_array($this->gender_type, ['female', 'mixed']),
            'other' => $this->gender_type === 'mixed',
            default => false,
        };
    }

    /**
     * Get all floors in this block (generates array of floor names)
     */
    public function getFloorsListAttribute()
    {
        $floors = [];
        for ($i = 1; $i <= $this->total_floors; $i++) {
            $floors[] = $i == 1 ? 'Ground Floor' : $i . 'th Floor';
        }
        return $floors;
    }

    /**
     * Get room numbers that should exist in this block based on configuration
     */
    public function getExpectedRoomNumbersAttribute()
    {
        if (!$this->rooms_per_floor) {
            return [];
        }

        $rooms = [];
        for ($floor = 1; $floor <= $this->total_floors; $floor++) {
            for ($room = 1; $room <= $this->rooms_per_floor; $room++) {
                $roomNumber = $this->code . sprintf("%02d%02d", $floor, $room);
                $rooms[] = $roomNumber;
            }
        }
        return $rooms;
    }

    /**
     * Get missing rooms that should exist but don't
     */
    public function getMissingRoomsAttribute()
    {
        $expected = $this->expected_room_numbers;
        $existing = $this->rooms()->pluck('room_number')->toArray();

        return array_diff($expected, $existing);
    }

    /**
     * Scope a query to only include active blocks
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope a query to only include blocks with available rooms
     */
    public function scopeWithAvailableRooms($query)
    {
        return $query->whereHas('rooms', function ($q) {
            $q->where('is_active', true)
                ->whereColumn('current_occupants', '<', 'capacity');
        });
    }

    /**
     * Scope a query to filter by gender type
     */
    public function scopeOfGenderType($query, $genderType)
    {
        if (in_array($genderType, ['male', 'female', 'mixed'])) {
            return $query->where('gender_type', $genderType);
        }
        return $query;
    }

    /**
     * Scope a query to filter blocks available for a specific user gender
     */
    public function scopeForGender($query, $gender)
    {
        if ($gender === 'male') {
            return $query->whereIn('gender_type', ['male', 'mixed']);
        } elseif ($gender === 'female') {
            return $query->whereIn('gender_type', ['female', 'mixed']);
        } elseif ($gender === 'other') {
            return $query->where('gender_type', 'mixed');
        }
        return $query;
    }

    /**
     * Scope a query to order blocks by custom order then name
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order')->orderBy('name');
    }

    /**
     * Get the number of rooms that are fully occupied
     */
    public function getFullRoomsCountAttribute()
    {
        return $this->fullRooms()->count();
    }

    /**
     * Get the number of rooms with available beds
     */
    public function getAvailableRoomsCountAttribute()
    {
        return $this->availableRooms()->count();
    }

    /**
     * Get occupancy summary for dashboard
     */
    public function getOccupancySummaryAttribute()
    {
        return [
            'total_rooms' => $this->total_rooms_count,
            'active_rooms' => $this->active_rooms_count,
            'available_rooms' => $this->available_rooms_count,
            'full_rooms' => $this->full_rooms_count,
            'total_capacity' => $this->total_capacity,
            'current_occupants' => $this->current_occupants,
            'available_beds' => $this->available_beds,
            'occupancy_percentage' => $this->occupancy_percentage,
            'gender_type' => $this->gender_type,
            'status' => $this->status,
        ];
    }

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();

        // Auto-capitalize code before saving
        static::saving(function ($block) {
            $block->code = strtoupper($block->code);
        });

        // When deleting a block, check if it has rooms
        static::deleting(function ($block) {
            if ($block->rooms()->count() > 0) {
                throw new \Exception('Cannot delete block with existing rooms.');
            }
        });
    }
}
