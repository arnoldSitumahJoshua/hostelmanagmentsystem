<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'message',
        'type',
        'target_audience',
        'is_active',
        'scheduled_at',
        'expires_at',
        'created_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'scheduled_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    /**
     * Get the user who created the notification
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the users associated with this notification
     */
    public function users()
    {
        return $this->belongsToMany(User::class)
            ->withPivot('is_read', 'read_at')
            ->withTimestamps();
    }

    /**
     * Get read status for a specific user
     */
    public function isReadBy($userId)
    {
        return $this->users()
            ->where('user_id', $userId)
            ->wherePivot('is_read', true)
            ->exists();
    }

    /**
     * Mark as read for a specific user
     */
    public function markAsRead($userId)
    {
        $this->users()->updateExistingPivot($userId, [
            'is_read' => true,
            'read_at' => now(),
        ]);
    }

    /**
     * Scope for active notifications
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('scheduled_at')
                    ->orWhere('scheduled_at', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            });
    }

    /**
     * Scope for target audience
     */
    public function scopeForAudience($query, $audience)
    {
        if ($audience === 'students') {
            return $query->whereIn('target_audience', ['all', 'students']);
        } elseif ($audience === 'staff') {
            return $query->whereIn('target_audience', ['all', 'staff']);
        }
        return $query;
    }

    /**
     * Get notification type badge
     */
    public function getTypeBadgeAttribute()
    {
        return match ($this->type) {
            'success' => '<span class="badge bg-success">Success</span>',
            'warning' => '<span class="badge bg-warning">Warning</span>',
            'danger' => '<span class="badge bg-danger">Urgent</span>',
            default => '<span class="badge bg-info">Info</span>',
        };
    }

    /**
     * Get formatted schedule info
     */
    public function getScheduleInfoAttribute()
    {
        if ($this->scheduled_at && $this->scheduled_at > now()) {
            return 'Scheduled for ' . $this->scheduled_at->format('d M Y, h:i A');
        }
        return 'Published ' . $this->created_at->diffForHumans();
    }
}
