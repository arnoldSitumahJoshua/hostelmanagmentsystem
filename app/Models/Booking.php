<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class Booking extends Model
{
    use HasFactory;

    /**
     * Booking status constants
     */
    const STATUS_PENDING = 'pending';
    const STATUS_APPROVED = 'approved';
    const STATUS_CONFIRMED = 'confirmed';
    const STATUS_REJECTED = 'rejected';
    const STATUS_CANCELLED = 'cancelled';
    const STATUS_COMPLETED = 'completed';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'room_id',
        'check_in_date',
        'check_out_date',
        'status',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'check_in_date' => 'date',
        'check_out_date' => 'date',
        'status' => 'string',
    ];

    /**
     * The model's attributes.
     *
     * @var array
     */
    protected $attributes = [
        'status' => self::STATUS_PENDING,
    ];

    /**
     * Get the user that owns the booking
     */
    public function user()
    {
        return $this->belongsTo(User::class)->withDefault([
            'name' => 'Deleted User',
            'email' => 'deleted@example.com',
            'registration_number' => 'N/A',
            'gender' => 'other',
        ]);
    }

    /**
     * Get the room that owns the booking
     */
    public function room()
    {
        return $this->belongsTo(Room::class)->withDefault([
            'room_number' => 'Deleted Room',
            'capacity' => 0,
            'block_id' => null,
        ]);
    }

    /**
     * Get the block through the room relationship
     */
    public function block()
    {
        return $this->hasOneThrough(
            Block::class,
            Room::class,
            'id', // Foreign key on rooms table
            'id', // Foreign key on blocks table
            'room_id', // Local key on bookings table
            'block_id' // Local key on rooms table
        );
    }

    /**
     * Check if booking is pending
     */
    public function isPending()
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * Check if booking is approved
     */
    public function isApproved()
    {
        return $this->status === self::STATUS_APPROVED;
    }

    /**
     * Check if booking is confirmed (for backward compatibility)
     */
    public function isConfirmed()
    {
        return $this->status === self::STATUS_CONFIRMED ||
            $this->status === self::STATUS_APPROVED;
    }

    /**
     * Check if booking is rejected
     */
    public function isRejected()
    {
        return $this->status === self::STATUS_REJECTED;
    }

    /**
     * Check if booking is cancelled
     */
    public function isCancelled()
    {
        return $this->status === self::STATUS_CANCELLED;
    }

    /**
     * Check if booking is completed
     */
    public function isCompleted()
    {
        return $this->status === self::STATUS_COMPLETED;
    }

    /**
     * Check if booking is active (pending, approved, or confirmed)
     */
    public function isActive()
    {
        return in_array($this->status, [
            self::STATUS_PENDING,
            self::STATUS_APPROVED,
            self::STATUS_CONFIRMED,
        ]);
    }

    /**
     * Check if booking can be cancelled
     */
    public function canBeCancelled()
    {
        return in_array($this->status, [
            self::STATUS_PENDING,
            self::STATUS_APPROVED,
            self::STATUS_CONFIRMED,
        ]);
    }

    /**
     * Check if booking can be approved (admin only)
     */
    public function canBeApproved()
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * Check if booking can be rejected (admin only)
     */
    public function canBeRejected()
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * Get status badge HTML
     */
    public function getStatusBadgeAttribute()
    {
        return match ($this->status) {
            self::STATUS_PENDING => '<span class="badge bg-warning">Pending</span>',
            self::STATUS_APPROVED => '<span class="badge bg-success">Approved</span>',
            self::STATUS_CONFIRMED => '<span class="badge bg-success">Confirmed</span>',
            self::STATUS_REJECTED => '<span class="badge bg-danger">Rejected</span>',
            self::STATUS_CANCELLED => '<span class="badge bg-secondary">Cancelled</span>',
            self::STATUS_COMPLETED => '<span class="badge bg-info">Completed</span>',
            default => '<span class="badge bg-light">Unknown</span>',
        };
    }

    /**
     * Get status color for charts/progress
     */
    public function getStatusColorAttribute()
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'warning',
            self::STATUS_APPROVED => 'success',
            self::STATUS_CONFIRMED => 'success',
            self::STATUS_REJECTED => 'danger',
            self::STATUS_CANCELLED => 'secondary',
            self::STATUS_COMPLETED => 'info',
            default => 'light',
        };
    }

    /**
     * Scope a query to only include active bookings
     */
    public function scopeActive($query)
    {
        return $query->whereIn('status', [
            self::STATUS_PENDING,
            self::STATUS_APPROVED,
            self::STATUS_CONFIRMED,
        ]);
    }

    /**
     * Scope a query to only include confirmed/approved bookings
     */
    public function scopeConfirmed($query)
    {
        return $query->whereIn('status', [
            self::STATUS_APPROVED,
            self::STATUS_CONFIRMED,
        ]);
    }

    /**
     * Scope a query to only include pending bookings
     */
    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    /**
     * Scope a query to only include approved bookings
     */
    public function scopeApproved($query)
    {
        return $query->where('status', self::STATUS_APPROVED);
    }

    /**
     * Scope a query to only include rejected bookings
     */
    public function scopeRejected($query)
    {
        return $query->where('status', self::STATUS_REJECTED);
    }

    /**
     * Scope a query to only include cancelled bookings
     */
    public function scopeCancelled($query)
    {
        return $query->where('status', self::STATUS_CANCELLED);
    }

    /**
     * Scope a query to only include completed bookings
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', self::STATUS_COMPLETED);
    }

    /**
     * Scope a query to filter by date range
     */
    public function scopeDateBetween($query, $startDate, $endDate)
    {
        return $query->whereBetween('created_at', [$startDate, $endDate]);
    }

    /**
     * Scope a query to filter by check-in date range
     */
    public function scopeCheckInBetween($query, $startDate, $endDate)
    {
        return $query->whereBetween('check_in_date', [$startDate, $endDate]);
    }

    /**
     * Scope a query to filter by check-out date range
     */
    public function scopeCheckOutBetween($query, $startDate, $endDate)
    {
        return $query->whereBetween('check_out_date', [$startDate, $endDate]);
    }

    /**
     * Scope a query to filter by user gender
     */
    public function scopeForGender($query, $gender)
    {
        return $query->whereHas('user', function ($q) use ($gender) {
            $q->where('gender', $gender);
        });
    }

    /**
     * Scope a query to filter by block gender type
     */
    public function scopeForBlockGender($query, $genderType)
    {
        return $query->whereHas('room.block', function ($q) use ($genderType) {
            $q->where('gender_type', $genderType);
        });
    }

    /**
     * Scope a query to filter by room capacity
     */
    public function scopeWithRoomCapacity($query, $capacity)
    {
        return $query->whereHas('room', function ($q) use ($capacity) {
            $q->where('capacity', $capacity);
        });
    }

    /**
     * Check if user has an active booking
     */
    public static function userHasActiveBooking($userId)
    {
        return self::where('user_id', $userId)
            ->whereIn('status', [
                self::STATUS_PENDING,
                self::STATUS_APPROVED,
                self::STATUS_CONFIRMED,
            ])
            ->exists();
    }

    /**
     * Get user's active booking
     */
    public static function getUserActiveBooking($userId)
    {
        return self::with(['room', 'room.block'])
            ->where('user_id', $userId)
            ->whereIn('status', [
                self::STATUS_PENDING,
                self::STATUS_APPROVED,
                self::STATUS_CONFIRMED,
            ])
            ->first();
    }

    /**
     * Get pending bookings count
     */
    public static function getPendingCount()
    {
        return self::where('status', self::STATUS_PENDING)->count();
    }

    /**
     * Get approved bookings count
     */
    public static function getApprovedCount()
    {
        return self::where('status', self::STATUS_APPROVED)->count();
    }

    /**
     * Get today's bookings
     */
    public static function getTodaysBookings()
    {
        return self::whereDate('created_at', today())
            ->with(['user', 'room'])
            ->get();
    }

    /**
     * Get upcoming check-ins
     */
    public static function getUpcomingCheckIns($days = 7)
    {
        return self::whereIn('status', [self::STATUS_APPROVED, self::STATUS_CONFIRMED])
            ->whereBetween('check_in_date', [today(), today()->addDays($days)])
            ->with(['user', 'room'])
            ->orderBy('check_in_date')
            ->get();
    }

    /**
     * Get upcoming check-outs
     */
    public static function getUpcomingCheckOuts($days = 7)
    {
        return self::whereIn('status', [self::STATUS_APPROVED, self::STATUS_CONFIRMED])
            ->whereBetween('check_out_date', [today(), today()->addDays($days)])
            ->with(['user', 'room'])
            ->orderBy('check_out_date')
            ->get();
    }

    /**
     * Get statistics for dashboard
     */
    public static function getStatistics()
    {
        return [
            'total' => self::count(),
            'pending' => self::where('status', self::STATUS_PENDING)->count(),
            'approved' => self::where('status', self::STATUS_APPROVED)->count(),
            'confirmed' => self::where('status', self::STATUS_CONFIRMED)->count(),
            'rejected' => self::where('status', self::STATUS_REJECTED)->count(),
            'cancelled' => self::where('status', self::STATUS_CANCELLED)->count(),
            'completed' => self::where('status', self::STATUS_COMPLETED)->count(),
            'active' => self::active()->count(),
            'today' => self::whereDate('created_at', today())->count(),
            'this_week' => self::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            'this_month' => self::whereMonth('created_at', now()->month)->count(),
        ];
    }

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();

        // Auto-generate booking reference or perform other actions
        static::creating(function ($booking) {
            // You can add any pre-creation logic here
        });

        // Log status changes
        static::updating(function ($booking) {
            if ($booking->isDirty('status')) {
                $oldStatus = $booking->getOriginal('status');
                $newStatus = $booking->status;

                // Log status change
                Log::info("Booking #{$booking->id} status changed from {$oldStatus} to {$newStatus}");
            }
        });
    }
}
