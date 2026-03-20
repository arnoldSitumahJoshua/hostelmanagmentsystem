<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class NotificationController extends Controller
{
    /**
     * Display a listing of notifications
     */
    public function index(Request $request)
    {
        $query = Notification::with('creator')->orderBy('created_at', 'desc');

        // Filter by status
        if ($request->has('status') && $request->status != 'all') {
            if ($request->status == 'active') {
                $query->where('is_active', true);
            } elseif ($request->status == 'inactive') {
                $query->where('is_active', false);
            }
        }

        // Filter by type
        if ($request->has('type') && !empty($request->type)) {
            $query->where('type', $request->type);
        }

        // Search
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%");
            });
        }

        $notifications = $query->paginate(15)->withQueryString();

        // Get statistics
        $totalNotifications = Notification::count();
        $activeNotifications = Notification::where('is_active', true)->count();
        $scheduledNotifications = Notification::where('scheduled_at', '>', now())->count();
        $expiredNotifications = Notification::where('expires_at', '<', now())->count();

        return view('admin.notifications.index', compact(
            'notifications',
            'totalNotifications',
            'activeNotifications',
            'scheduledNotifications',
            'expiredNotifications'
        ));
    }

    /**
     * Show form for creating a new notification
     */
    public function create()
    {
        $users = User::where('is_admin', false)->orderBy('name')->get(['id', 'name', 'email']);
        return view('admin.notifications.form', compact('users'));
    }

    /**
     * Store a newly created notification
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'type' => 'required|in:info,success,warning,danger',
            'target_audience' => 'required|in:all,students,staff,specific',
            'specific_users' => 'required_if:target_audience,specific|array',
            'specific_users.*' => 'exists:users,id',
            'scheduled_at' => 'nullable|date|after_or_equal:now',
            'expires_at' => 'nullable|date|after:scheduled_at',
            'is_active' => 'sometimes|boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();

        try {
            // Create notification
            $notification = Notification::create([
                'title' => $request->title,
                'message' => $request->message,
                'type' => $request->type,
                'target_audience' => $request->target_audience,
                'is_active' => $request->has('is_active'),
                'scheduled_at' => $request->scheduled_at,
                'expires_at' => $request->expires_at,
                'created_by' => Auth::id(),
            ]);

            // Attach specific users if target audience is 'specific'
            if ($request->target_audience === 'specific' && $request->has('specific_users')) {
                $notification->users()->attach($request->specific_users);
            }

            DB::commit();

            return redirect()->route('admin.notifications.index')
                ->with('success', 'Notification created successfully!');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                ->with('error', 'Error creating notification: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified notification
     */
    public function show($id)
    {
        $notification = Notification::with('creator')->findOrFail($id);

        // Get read statistics
        $totalRecipients = $this->getRecipientCount($notification);
        $readCount = $notification->users()->wherePivot('is_read', true)->count();
        $readPercentage = $totalRecipients > 0 ? round(($readCount / $totalRecipients) * 100, 2) : 0;

        return view('admin.notifications.show', compact('notification', 'totalRecipients', 'readCount', 'readPercentage'));
    }

    /**
     * Show form for editing notification
     */
    public function edit($id)
    {
        $notification = Notification::findOrFail($id);
        $users = User::where('is_admin', false)->orderBy('name')->get(['id', 'name', 'email']);

        // Get specific user IDs if applicable
        $selectedUsers = $notification->users()->pluck('user_id')->toArray();

        return view('admin.notifications.form', compact('notification', 'users', 'selectedUsers'));
    }

    /**
     * Update the specified notification
     */
    public function update(Request $request, $id)
    {
        $notification = Notification::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'type' => 'required|in:info,success,warning,danger',
            'target_audience' => 'required|in:all,students,staff,specific',
            'specific_users' => 'required_if:target_audience,specific|array',
            'specific_users.*' => 'exists:users,id',
            'scheduled_at' => 'nullable|date',
            'expires_at' => 'nullable|date|after:scheduled_at',
            'is_active' => 'sometimes|boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();

        try {
            // Update notification
            $notification->update([
                'title' => $request->title,
                'message' => $request->message,
                'type' => $request->type,
                'target_audience' => $request->target_audience,
                'is_active' => $request->has('is_active'),
                'scheduled_at' => $request->scheduled_at,
                'expires_at' => $request->expires_at,
            ]);

            // Update specific users
            if ($request->target_audience === 'specific') {
                $notification->users()->sync($request->specific_users ?? []);
            } else {
                $notification->users()->detach();
            }

            DB::commit();

            return redirect()->route('admin.notifications.index')
                ->with('success', 'Notification updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                ->with('error', 'Error updating notification: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified notification
     */
    public function destroy($id)
    {
        $notification = Notification::findOrFail($id);
        $notification->delete();

        return redirect()->route('admin.notifications.index')
            ->with('success', 'Notification deleted successfully!');
    }

    /**
     * Toggle notification active status
     */
    public function toggleStatus($id)
    {
        $notification = Notification::findOrFail($id);
        $notification->is_active = !$notification->is_active;
        $notification->save();

        $status = $notification->is_active ? 'activated' : 'deactivated';

        return redirect()->back()
            ->with('success', "Notification {$status} successfully!");
    }

    /**
     * Duplicate a notification
     */
    public function duplicate($id)
    {
        $original = Notification::findOrFail($id);

        $notification = Notification::create([
            'title' => $original->title . ' (Copy)',
            'message' => $original->message,
            'type' => $original->type,
            'target_audience' => $original->target_audience,
            'is_active' => false,
            'scheduled_at' => null,
            'expires_at' => null,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('admin.notifications.edit', $notification->id)
            ->with('success', 'Notification duplicated successfully! You can now edit it.');
    }

    /**
     * Send test notification
     */
    public function sendTest($id)
    {
        $notification = Notification::findOrFail($id);

        // Attach current user for testing
        $notification->users()->syncWithoutDetaching([Auth::id()]);

        return redirect()->back()
            ->with('success', 'Test notification sent to you!');
    }

    /**
     * Get recent notifications for dropdown
     */
    /**
     * Get recent notifications for dropdown
     */
    public function getRecent()
    {
        $notifications = Notification::with('creator')
            ->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('scheduled_at')
                    ->orWhere('scheduled_at', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($notification) {
                // Check if current user has read this notification
                $isRead = $notification->users()
                    ->where('user_id', Auth::id())
                    ->wherePivot('is_read', true)
                    ->exists();

                return [
                    'id' => $notification->id,
                    'title' => $notification->title,
                    'message' => substr($notification->message, 0, 100) . (strlen($notification->message) > 100 ? '...' : ''),
                    'type' => $notification->type,
                    'created_at' => $notification->created_at->diffForHumans(),
                    'is_read' => $isRead,
                    'url' => route('admin.notifications.show', $notification->id),
                ];
            });

        // Get unread count
        $unreadCount = Notification::where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('scheduled_at')
                    ->orWhere('scheduled_at', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->whereDoesntHave('users', function ($q) {
                $q->where('user_id', Auth::id())
                    ->where('is_read', true);
            })
            ->count();

        return response()->json([
            'notifications' => $notifications,
            'unread_count' => $unreadCount
        ]);
    }

    /**
     * Bulk delete notifications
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

        $count = Notification::whereIn('id', $request->notification_ids)->delete();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "{$count} notifications deleted successfully!",
                'count' => $count
            ]);
        }

        return redirect()->route('admin.notifications.index')
            ->with('success', "{$count} notifications deleted successfully!");
    }

    /**
     * Bulk mark notifications as read
     */
    public function bulkMarkRead(Request $request)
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
                if ($notification->users()->where('user_id', $userId)->exists()) {
                    $notification->markAsRead($userId);
                } else {
                    $notification->users()->attach($userId, [
                        'is_read' => true,
                        'read_at' => now(),
                    ]);
                }
                $count++;
            }
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "{$count} notifications marked as read!",
                'count' => $count
            ]);
        }

        return redirect()->route('admin.notifications.index')
            ->with('success', "{$count} notifications marked as read!");
    }

    /**
     * Get notification statistics
     */
    public function statistics()
    {
        $stats = [
            'total' => Notification::count(),
            'active' => Notification::where('is_active', true)->count(),
            'scheduled' => Notification::where('scheduled_at', '>', now())->count(),
            'expired' => Notification::where('expires_at', '<', now())->count(),
            'by_type' => [
                'info' => Notification::where('type', 'info')->count(),
                'success' => Notification::where('type', 'success')->count(),
                'warning' => Notification::where('type', 'warning')->count(),
                'danger' => Notification::where('type', 'danger')->count(),
            ],
            'by_audience' => [
                'all' => Notification::where('target_audience', 'all')->count(),
                'students' => Notification::where('target_audience', 'students')->count(),
                'staff' => Notification::where('target_audience', 'staff')->count(),
                'specific' => Notification::where('target_audience', 'specific')->count(),
            ],
        ];

        return response()->json($stats);
    }

    /**
     * Get recipient count for a notification
     */
    private function getRecipientCount($notification)
    {
        if ($notification->target_audience === 'specific') {
            return $notification->users()->count();
        }

        $query = User::query();

        if ($notification->target_audience === 'students') {
            $query->where('is_admin', false);
        } elseif ($notification->target_audience === 'staff') {
            $query->where('is_admin', true);
        }

        return $query->count();
    }
}
