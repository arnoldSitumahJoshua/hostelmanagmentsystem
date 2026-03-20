<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class NotificationController extends Controller
{
    /**
     * Display a listing of notifications for the student
     */
    /**
     * Display a listing of notifications for the student
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        // Get notifications meant for this user (excluding deleted ones)
        $query = Notification::with('creator')
            ->where('is_active', true)
            ->where(function ($q) use ($user) {
                $q->where(function ($sub) use ($user) {
                    // Global notifications
                    $sub->whereIn('target_audience', ['all', 'students']);
                })->orWhereHas('users', function ($sub) use ($user) {
                    // Specific user notifications
                    $sub->where('user_id', $user->id);
                });
            })
            ->where(function ($q) {
                $q->whereNull('scheduled_at')
                    ->orWhere('scheduled_at', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            // Exclude notifications that the user has deleted
            ->whereDoesntHave('users', function ($q) use ($user) {
                $q->where('user_id', $user->id)
                    ->whereNotNull('deleted_at');
            });

        // Filter by read status
        if ($request->has('filter') && $request->filter === 'unread') {
            $query->whereDoesntHave('users', function ($q) use ($user) {
                $q->where('user_id', $user->id)
                    ->where('is_read', true);
            });
        } elseif ($request->has('filter') && $request->filter === 'read') {
            $query->whereHas('users', function ($q) use ($user) {
                $q->where('user_id', $user->id)
                    ->where('is_read', true);
            });
        }

        $notifications = $query->orderBy('created_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        // Get unread count (excluding deleted)
        $unreadCount = $this->getUnreadCount();

        return view('student.notifications.index', compact('notifications', 'unreadCount'));
    }

    /**
     * Display the specified notification
     */
    public function show($id)
    {
        $user = Auth::user();

        $notification = Notification::with('creator')
            ->where('is_active', true)
            ->where(function ($q) use ($user) {
                $q->where(function ($sub) use ($user) {
                    $sub->whereIn('target_audience', ['all', 'students']);
                })->orWhereHas('users', function ($sub) use ($user) {
                    $sub->where('user_id', $user->id);
                });
            })
            ->findOrFail($id);

        // Mark as read
        if (!$notification->users()->where('user_id', $user->id)->wherePivot('is_read', true)->exists()) {
            if ($notification->users()->where('user_id', $user->id)->exists()) {
                $notification->markAsRead($user->id);
            } else {
                $notification->users()->attach($user->id, [
                    'is_read' => true,
                    'read_at' => now(),
                ]);
            }
        }

        // Get next and previous notifications
        $nextNotification = Notification::where('created_at', '>', $notification->created_at)
            ->where('is_active', true)
            ->where(function ($q) use ($user) {
                $q->whereIn('target_audience', ['all', 'students'])
                    ->orWhereHas('users', fn($sub) => $sub->where('user_id', $user->id));
            })
            ->orderBy('created_at')
            ->first();

        $prevNotification = Notification::where('created_at', '<', $notification->created_at)
            ->where('is_active', true)
            ->where(function ($q) use ($user) {
                $q->whereIn('target_audience', ['all', 'students'])
                    ->orWhereHas('users', fn($sub) => $sub->where('user_id', $user->id));
            })
            ->orderBy('created_at', 'desc')
            ->first();

        return view('student.notifications.show', compact('notification', 'nextNotification', 'prevNotification'));
    }

    /**
     * Mark notification as read
     */
    public function markAsRead($id)
    {
        $user = Auth::user();
        $notification = Notification::findOrFail($id);

        if ($notification->users()->where('user_id', $user->id)->exists()) {
            $notification->markAsRead($user->id);
        } else {
            $notification->users()->attach($user->id, [
                'is_read' => true,
                'read_at' => now(),
            ]);
        }

        if (request()->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return redirect()->back()->with('success', 'Notification marked as read');
    }

    /**
     * Mark all notifications as read
     */
    public function markAllAsRead()
    {
        $user = Auth::user();

        $notifications = Notification::where('is_active', true)
            ->where(function ($q) use ($user) {
                $q->whereIn('target_audience', ['all', 'students'])
                    ->orWhereHas('users', fn($sub) => $sub->where('user_id', $user->id));
            })
            ->where(function ($q) {
                $q->whereNull('scheduled_at')
                    ->orWhere('scheduled_at', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->get();

        foreach ($notifications as $notification) {
            if ($notification->users()->where('user_id', $user->id)->exists()) {
                if (!$notification->users()->where('user_id', $user->id)->wherePivot('is_read', true)->exists()) {
                    $notification->markAsRead($user->id);
                }
            } else {
                $notification->users()->attach($user->id, [
                    'is_read' => true,
                    'read_at' => now(),
                ]);
            }
        }

        if (request()->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return redirect()->back()->with('success', 'All notifications marked as read');
    }

    /**
     * Get unread notifications count (for AJAX polling)
     */
    /**
     * Get unread notifications count (for AJAX polling)
     */
    public function getUnreadCount()
    {
        $user = Auth::user();

        $count = Notification::where('is_active', true)
            ->where(function ($q) use ($user) {
                $q->whereIn('target_audience', ['all', 'students'])
                    ->orWhereHas('users', fn($sub) => $sub->where('user_id', $user->id));
            })
            ->where(function ($q) {
                $q->whereNull('scheduled_at')
                    ->orWhere('scheduled_at', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            // Exclude deleted notifications
            ->whereDoesntHave('users', function ($q) use ($user) {
                $q->where('user_id', $user->id)
                    ->whereNotNull('deleted_at');
            })
            ->whereDoesntHave('users', function ($q) use ($user) {
                $q->where('user_id', $user->id)
                    ->where('is_read', true);
            })
            ->count();

        if (request()->wantsJson()) {
            return response()->json(['unread_count' => $count]);
        }

        return $count;
    }

    /**
     * Get recent notifications for dropdown
     */
    /**
     * Get recent notifications for dropdown
     */
    /**
     * Get recent notifications for dropdown
     */
    public function getRecent()
    {
        $user = Auth::user();

        $notifications = Notification::with('creator')
            ->where('is_active', true)
            ->where(function ($q) use ($user) {
                $q->whereIn('target_audience', ['all', 'students'])
                    ->orWhereHas('users', fn($sub) => $sub->where('user_id', $user->id));
            })
            ->where(function ($q) {
                $q->whereNull('scheduled_at')
                    ->orWhere('scheduled_at', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            // Exclude deleted notifications
            ->whereDoesntHave('users', function ($q) use ($user) {
                $q->where('user_id', $user->id)
                    ->whereNotNull('deleted_at');
            })
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($notification) use ($user) {
                $pivot = $notification->users()->where('user_id', $user->id)->first();
                $isRead = $pivot ? (bool)$pivot->pivot->is_read : false;

                return [
                    'id' => $notification->id,
                    'title' => $notification->title,
                    'message' => substr($notification->message, 0, 100) . (strlen($notification->message) > 100 ? '...' : ''),
                    'type' => $notification->type,
                    'created_at' => $notification->created_at->diffForHumans(),
                    'is_read' => $isRead,
                    'url' => route('student.notifications.show', $notification->id),
                ];
            });

        // Get unread count
        $unreadCount = $this->getUnreadCount();

        return response()->json([
            'notifications' => $notifications,
            'unread_count' => $unreadCount
        ]);
    }
    /**
     * Delete a notification for the current user (hide from view)
     */
    /**
     * Delete a notification for the current user (hide from view)
     */
    public function delete($id)
    {
        $user = Auth::user();
        $notification = Notification::findOrFail($id);

        // For specific user notifications, we can detach
        // For global notifications, we need to mark as deleted for this user
        if ($notification->target_audience === 'specific') {
            // If it's a specific notification, we can detach
            $notification->users()->detach($user->id);
        } else {
            // For global notifications, we need to attach with a deleted flag
            // First check if there's an existing pivot record
            $pivot = $notification->users()->where('user_id', $user->id)->first();

            if ($pivot) {
                // Update existing pivot to mark as deleted
                $notification->users()->updateExistingPivot($user->id, [
                    'deleted_at' => now(),
                ]);
            } else {
                // Create new pivot with deleted flag
                $notification->users()->attach($user->id, [
                    'is_read' => false,
                    'read_at' => null,
                    'deleted_at' => now(),
                ]);
            }
        }

        // Add a column to track deleted notifications
        // You'll need to run a migration to add 'deleted_at' to the pivot table

        if (request()->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return redirect()->route('student.notifications.index')
            ->with('success', 'Notification removed');
    }

    /**
     * Get notification statistics for the user
     */
    public function statistics()
    {
        $user = Auth::user();

        $total = Notification::where('is_active', true)
            ->where(function ($q) use ($user) {
                $q->whereIn('target_audience', ['all', 'students'])
                    ->orWhereHas('users', fn($sub) => $sub->where('user_id', $user->id));
            })
            ->count();

        $unread = $this->getUnreadCount();

        $read = $total - $unread;

        return response()->json([
            'total' => $total,
            'unread' => $unread,
            'read' => $read,
        ]);
    }

    /**
     * Get notifications by type
     */
    public function byType($type)
    {
        $user = Auth::user();

        $notifications = Notification::with('creator')
            ->where('is_active', true)
            ->where('type', $type)
            ->where(function ($q) use ($user) {
                $q->whereIn('target_audience', ['all', 'students'])
                    ->orWhereHas('users', fn($sub) => $sub->where('user_id', $user->id));
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('student.notifications.index', compact('notifications'));
    }

    /**
     * Bulk delete notifications for the current user
     */
    /**
     * Bulk delete notifications for the current user
     */
    public function bulkDelete(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'notification_ids' => 'required|array',
            'notification_ids.*' => 'exists:notifications,id',
        ]);

        if ($validator->fails()) {
            if ($request->wantsJson()) {
                return response()->json(['error' => $validator->errors()], 422);
            }
            return redirect()->back()->withErrors($validator);
        }

        $userId = Auth::id();
        $count = 0;

        foreach ($request->notification_ids as $id) {
            $notification = Notification::find($id);
            if ($notification) {
                // Check if there's an existing pivot
                $pivot = $notification->users()->where('user_id', $userId)->first();

                if ($pivot) {
                    // Update existing pivot to mark as deleted
                    $notification->users()->updateExistingPivot($userId, [
                        'deleted_at' => now(),
                    ]);
                } else {
                    // Create new pivot with deleted flag
                    $notification->users()->attach($userId, [
                        'is_read' => false,
                        'read_at' => null,
                        'deleted_at' => now(),
                    ]);
                }
                $count++;
            }
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "{$count} notifications deleted successfully!",
                'count' => $count
            ]);
        }

        return redirect()->route('student.notifications.index')
            ->with('success', "{$count} notifications deleted successfully!");
    }

    
    /**
     * Search notifications
     */
    public function search(Request $request)
    {
        $user = Auth::user();
        $query = $request->get('q');

        $notifications = Notification::with('creator')
            ->where('is_active', true)
            ->where(function ($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                    ->orWhere('message', 'like', "%{$query}%");
            })
            ->where(function ($q) use ($user) {
                $q->whereIn('target_audience', ['all', 'students'])
                    ->orWhereHas('users', fn($sub) => $sub->where('user_id', $user->id));
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('student.notifications.index', compact('notifications'));
    }
}
