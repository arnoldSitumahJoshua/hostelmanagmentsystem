<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Block;
use App\Models\Booking;
use App\Models\Room;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class SettingsController extends Controller
{
    /**
     * Show settings page
     */
    public function index()
    {
        // Get all settings
        $settings = [
            // Room Configuration
            'default_room_capacity' => Setting::get('default_room_capacity', 4),

            // Furniture Defaults
            'default_track_furniture' => Setting::get('default_track_furniture', true),
            'default_chairs_per_room' => Setting::get('default_chairs_per_room', 4),
            'default_desks_per_room' => Setting::get('default_desks_per_room', 4),
            'default_keys_per_room' => Setting::get('default_keys_per_room', 2),

            // Booking Configuration
            'max_booking_days' => Setting::get('max_booking_days', 365),
            'min_booking_days' => Setting::get('min_booking_days', 30),
            'booking_approval_mode' => Setting::get('booking_approval_mode', 'automatic'),
            'max_bookings_per_student' => Setting::get('max_bookings_per_student', 1),
            'enable_waitlist' => Setting::get('enable_waitlist', false),
            'auto_cancel_unconfirmed' => Setting::get('auto_cancel_unconfirmed', 48),

            // System Configuration
            'maintenance_mode' => Setting::get('maintenance_mode', false),
            'allow_student_registration' => Setting::get('allow_student_registration', true),
            'session_timeout' => Setting::get('session_timeout', 120),

            // Notification Settings
            'enable_email_notifications' => Setting::get('enable_email_notifications', true),
            'enable_sms_notifications' => Setting::get('enable_sms_notifications', false),

            // Display Settings
            'system_currency' => Setting::get('system_currency', 'KES'),
            'date_format' => Setting::get('date_format', 'd M Y'),
            'time_format' => Setting::get('time_format', 'h:i A'),

            // Block Defaults
            'default_block_id' => Setting::get('default_block_id', null),
        ];

        // Get statistics
        $totalRooms = Room::count();
        $totalStudents = User::where('is_admin', false)->count();
        $totalBookings = Booking::count();
        $fullRooms = Room::full()->count();
        $availableBeds = Room::sum('capacity') - Room::sum('current_occupants');
        $pendingBookings = Booking::where('status', 'pending')->count();
        $totalBlocks = Block::count();
        $activeBlocks = Block::where('status', 'active')->count();

        // Furniture Statistics
        $roomsWithFurniture = Room::where('track_furniture', true)->count();
        $totalChairs = Room::sum('number_of_chairs');
        $totalDesks = Room::sum('number_of_desks');
        $totalKeys = Room::sum('number_of_keys');

        // Get recent activities
        $recentActivities = $this->getRecentActivities();

        // Get system info
        $systemInfo = $this->getSystemInfo();

        return view('admin.settings', compact(
            'settings',
            'totalRooms',
            'totalStudents',
            'totalBookings',
            'fullRooms',
            'availableBeds',
            'pendingBookings',
            'totalBlocks',
            'activeBlocks',
            'roomsWithFurniture',
            'totalChairs',
            'totalDesks',
            'totalKeys',
            'recentActivities',
            'systemInfo'
        ));
    }

    /**
     * Update settings
     */
    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            // Room Configuration
            'default_room_capacity' => 'required|integer|min:1|max:10',

            // Furniture Defaults
            'default_track_furniture' => 'sometimes|boolean',
            'default_chairs_per_room' => 'required|integer|min:0|max:20',
            'default_desks_per_room' => 'required|integer|min:0|max:20',
            'default_keys_per_room' => 'required|integer|min:0|max:10',

            // Booking Configuration
            'max_booking_days' => 'required|integer|min:1|max:365',
            'min_booking_days' => 'required|integer|min:1|max:30',
            'booking_approval_mode' => 'required|in:automatic,approval',
            'max_bookings_per_student' => 'required|integer|min:1|max:10',
            'enable_waitlist' => 'sometimes|boolean',
            'auto_cancel_unconfirmed' => 'required|integer|min:0|max:168',

            // System Configuration
            'maintenance_mode' => 'sometimes|boolean',
            'allow_student_registration' => 'sometimes|boolean',
            'session_timeout' => 'required|integer|min:5|max:480',

            // Notification Settings
            'enable_email_notifications' => 'sometimes|boolean',
            'enable_sms_notifications' => 'sometimes|boolean',

            // Display Settings
            'system_currency' => 'required|string|size:3',
            'date_format' => 'required|string',
            'time_format' => 'required|string',

            // Block Defaults
            'default_block_id' => 'nullable|exists:blocks,id',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Validate that min booking days is not greater than max booking days
        if ($request->min_booking_days > $request->max_booking_days) {
            return redirect()->back()
                ->withErrors(['min_booking_days' => 'Minimum booking days cannot be greater than maximum booking days'])
                ->withInput();
        }

        DB::beginTransaction();

        try {
            // Room Configuration
            Setting::updateOrCreate(
                ['key' => 'default_room_capacity'],
                [
                    'value' => $request->default_room_capacity,
                    'type' => 'integer',
                    'description' => 'Default capacity for new rooms'
                ]
            );

            // Furniture Defaults
            Setting::updateOrCreate(
                ['key' => 'default_track_furniture'],
                [
                    'value' => $request->has('default_track_furniture') ? '1' : '0',
                    'type' => 'boolean',
                    'description' => 'Enable furniture tracking by default for new rooms'
                ]
            );

            Setting::updateOrCreate(
                ['key' => 'default_chairs_per_room'],
                [
                    'value' => $request->default_chairs_per_room,
                    'type' => 'integer',
                    'description' => 'Default number of chairs per room'
                ]
            );

            Setting::updateOrCreate(
                ['key' => 'default_desks_per_room'],
                [
                    'value' => $request->default_desks_per_room,
                    'type' => 'integer',
                    'description' => 'Default number of desks per room'
                ]
            );

            Setting::updateOrCreate(
                ['key' => 'default_keys_per_room'],
                [
                    'value' => $request->default_keys_per_room,
                    'type' => 'integer',
                    'description' => 'Default number of keys per room'
                ]
            );

            // Booking Configuration
            Setting::updateOrCreate(
                ['key' => 'max_booking_days'],
                [
                    'value' => $request->max_booking_days,
                    'type' => 'integer',
                    'description' => 'Maximum days in advance for booking'
                ]
            );

            Setting::updateOrCreate(
                ['key' => 'min_booking_days'],
                [
                    'value' => $request->min_booking_days,
                    'type' => 'integer',
                    'description' => 'Minimum days for booking duration'
                ]
            );

            Setting::updateOrCreate(
                ['key' => 'booking_approval_mode'],
                [
                    'value' => $request->booking_approval_mode,
                    'type' => 'string',
                    'description' => 'Booking approval mode: automatic or approval'
                ]
            );

            Setting::updateOrCreate(
                ['key' => 'max_bookings_per_student'],
                [
                    'value' => $request->max_bookings_per_student,
                    'type' => 'integer',
                    'description' => 'Maximum active bookings allowed per student'
                ]
            );

            Setting::updateOrCreate(
                ['key' => 'enable_waitlist'],
                [
                    'value' => $request->has('enable_waitlist') ? '1' : '0',
                    'type' => 'boolean',
                    'description' => 'Enable waitlist for full rooms'
                ]
            );

            Setting::updateOrCreate(
                ['key' => 'auto_cancel_unconfirmed'],
                [
                    'value' => $request->auto_cancel_unconfirmed,
                    'type' => 'integer',
                    'description' => 'Auto-cancel unconfirmed bookings after X hours'
                ]
            );

            // System Configuration
            Setting::updateOrCreate(
                ['key' => 'maintenance_mode'],
                [
                    'value' => $request->has('maintenance_mode') ? '1' : '0',
                    'type' => 'boolean',
                    'description' => 'Put system in maintenance mode'
                ]
            );

            Setting::updateOrCreate(
                ['key' => 'allow_student_registration'],
                [
                    'value' => $request->has('allow_student_registration') ? '1' : '0',
                    'type' => 'boolean',
                    'description' => 'Allow new student registrations'
                ]
            );

            Setting::updateOrCreate(
                ['key' => 'session_timeout'],
                [
                    'value' => $request->session_timeout,
                    'type' => 'integer',
                    'description' => 'Session timeout in minutes'
                ]
            );

            // Notification Settings
            Setting::updateOrCreate(
                ['key' => 'enable_email_notifications'],
                [
                    'value' => $request->has('enable_email_notifications') ? '1' : '0',
                    'type' => 'boolean',
                    'description' => 'Send email notifications'
                ]
            );

            Setting::updateOrCreate(
                ['key' => 'enable_sms_notifications'],
                [
                    'value' => $request->has('enable_sms_notifications') ? '1' : '0',
                    'type' => 'boolean',
                    'description' => 'Send SMS notifications'
                ]
            );

            // Display Settings
            Setting::updateOrCreate(
                ['key' => 'system_currency'],
                [
                    'value' => strtoupper($request->system_currency),
                    'type' => 'string',
                    'description' => 'System currency code'
                ]
            );

            Setting::updateOrCreate(
                ['key' => 'date_format'],
                [
                    'value' => $request->date_format,
                    'type' => 'string',
                    'description' => 'Date display format'
                ]
            );

            Setting::updateOrCreate(
                ['key' => 'time_format'],
                [
                    'value' => $request->time_format,
                    'type' => 'string',
                    'description' => 'Time display format'
                ]
            );

            // Block Defaults
            Setting::updateOrCreate(
                ['key' => 'default_block_id'],
                [
                    'value' => $request->default_block_id,
                    'type' => 'integer',
                    'description' => 'Default block for new rooms'
                ]
            );

            // Log the settings update
            $this->logActivity('Settings updated', ['updated_by' => Auth::id()]);

            DB::commit();

            // Clear cache to apply new settings
            Artisan::call('config:clear');
            Artisan::call('cache:clear');

            $message = 'Settings updated successfully!';

            // Add specific message about booking mode
            if ($request->booking_approval_mode == 'approval') {
                $message .= ' Booking approval mode is now set to REQUIRE ADMIN APPROVAL.';
            } else {
                $message .= ' Booking approval mode is now set to AUTOMATIC CONFIRMATION.';
            }

            return redirect()->route('admin.settings')
                ->with('success', $message);
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                ->with('error', 'An error occurred while updating settings: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Reset all rooms to default capacity (admin tool)
     */
    public function resetRoomCapacities(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'new_capacity' => 'required|integer|min:1|max:10',
            'reset_furniture' => 'sometimes|boolean',
            'new_chairs' => 'required_if:reset_furniture,1|integer|min:0|max:20',
            'new_desks' => 'required_if:reset_furniture,1|integer|min:0|max:20',
            'new_keys' => 'required_if:reset_furniture,1|integer|min:0|max:10',
            'confirm' => 'required|accepted',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Check if there are any active bookings
        $activeBookings = Booking::whereIn('status', ['pending', 'approved', 'confirmed'])->count();

        if ($activeBookings > 0) {
            return redirect()->back()
                ->with('error', 'Cannot reset capacities while there are active bookings!');
        }

        DB::beginTransaction();

        try {
            $updateData = [
                'capacity' => $request->new_capacity,
                'current_occupants' => 0,
            ];

            // Reset furniture if requested
            if ($request->has('reset_furniture') && $request->reset_furniture) {
                $updateData = array_merge($updateData, [
                    'number_of_chairs' => $request->new_chairs,
                    'number_of_desks' => $request->new_desks,
                    'number_of_keys' => $request->new_keys,
                    'track_furniture' => true,
                ]);
            }

            // Update all rooms
            Room::query()->update($updateData);

            $this->logActivity('Room capacities reset', [
                'new_capacity' => $request->new_capacity,
                'reset_furniture' => $request->has('reset_furniture'),
            ]);

            DB::commit();

            return redirect()->route('admin.settings')
                ->with('success', "All rooms have been reset to capacity {$request->new_capacity}!");
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                ->with('error', 'An error occurred while resetting capacities.');
        }
    }

    /**
     * Clear all bookings (admin tool - use with caution)
     */
    public function clearAllBookings(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'confirm' => 'required|accepted',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Verify admin password
        if (!Hash::check($request->password, Auth::user()->password)) {
            return redirect()->back()
                ->with('error', 'Invalid password!');
        }

        // Begin transaction
        DB::beginTransaction();

        try {
            // Log the action before deletion
            $count = Booking::count();
            $this->logActivity('All bookings cleared', ['count' => $count]);

            // Delete all bookings
            Booking::truncate();

            // Reset all room occupants to 0
            Room::query()->update(['current_occupants' => 0]);

            DB::commit();

            return redirect()->route('admin.settings')
                ->with('success', "All bookings have been cleared successfully! {$count} records deleted.");
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                ->with('error', 'An error occurred while clearing bookings.');
        }
    }

    /**
     * Clear system cache
     */
    public function clearCache()
    {
        try {
            Artisan::call('cache:clear');
            Artisan::call('config:clear');
            Artisan::call('route:clear');
            Artisan::call('view:clear');

            $this->logActivity('System cache cleared');

            return redirect()->route('admin.settings')
                ->with('success', 'System cache cleared successfully!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to clear cache: ' . $e->getMessage());
        }
    }

    /**
     * Run database migrations
     */
    public function runMigrations()
    {
        try {
            Artisan::call('migrate', ['--force' => true]);

            $this->logActivity('Database migrations run');

            return redirect()->route('admin.settings')
                ->with('success', 'Database migrations completed successfully!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to run migrations: ' . $e->getMessage());
        }
    }

    /**
     * Update maintenance mode
     */
    public function toggleMaintenance(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'secret' => 'required|string|min:4|max:50',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator);
        }

        $currentMode = Setting::get('maintenance_mode', false);
        $newMode = !$currentMode;

        try {
            if ($newMode) {
                // Enable maintenance mode
                Artisan::call('down', [
                    '--secret' => $request->secret,
                    '--render' => 'errors.maintenance'
                ]);
            } else {
                // Disable maintenance mode
                Artisan::call('up');
            }

            Setting::updateOrCreate(
                ['key' => 'maintenance_mode'],
                [
                    'value' => $newMode ? '1' : '0',
                    'type' => 'boolean',
                    'description' => 'Put system in maintenance mode'
                ]
            );

            $this->logActivity('Maintenance mode toggled', ['new_state' => $newMode]);

            $status = $newMode ? 'enabled' : 'disabled';

            $message = $newMode
                ? "Maintenance mode enabled successfully! Use the secret key to access the site: " . url('/' . $request->secret)
                : "Maintenance mode disabled successfully! The site is now public.";

            return redirect()->route('admin.settings')
                ->with('success', $message);
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to toggle maintenance mode: ' . $e->getMessage());
        }
    }

    /**
     * Get recent system activities
     */
    private function getRecentActivities()
    {
        // You can implement this to fetch from an activities table
        // For now, return sample data
        return [
            ['action' => 'Settings updated', 'user' => Auth::user()->name, 'time' => now()->subMinutes(5)],
            ['action' => 'New room created', 'user' => Auth::user()->name, 'time' => now()->subHours(2)],
            ['action' => 'Booking approved', 'user' => Auth::user()->name, 'time' => now()->subHours(3)],
            ['action' => 'Student registered', 'user' => 'System', 'time' => now()->subHours(5)],
        ];
    }

    /**
     * Get system information
     */
    private function getSystemInfo()
    {
        return [
            'laravel_version' => app()->version(),
            'php_version' => phpversion(),
            'environment' => app()->environment(),
            'debug_mode' => config('app.debug'),
            'cache_driver' => config('cache.default'),
            'session_driver' => config('session.driver'),
            'queue_connection' => config('queue.default'),
            'timezone' => config('app.timezone'),
            'locale' => config('app.locale'),
        ];
    }

    /**
     * Log system activity
     */
    private function logActivity($action, $details = [])
    {
        Log::info('Admin Activity: ' . $action, array_merge([
            'admin_id' => Auth::id(),
            'admin_name' => Auth::user()->name,
            'timestamp' => now(),
        ], $details));
    }

    /**
     * Export settings as JSON
     */
    public function export()
    {
        $settings = Setting::all()->mapWithKeys(function ($item) {
            return [$item->key => $item->typed_value];
        });

        $filename = 'settings_' . date('Y-m-d_His') . '.json';

        return response()->json($settings, 200, [
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Content-Type' => 'application/json',
        ]);
    }

    /**
     * Import settings from JSON
     */
    public function import(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'settings_file' => 'required|file|mimes:json|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $json = file_get_contents($request->file('settings_file')->getRealPath());
            $settings = json_decode($json, true);

            DB::beginTransaction();

            foreach ($settings as $key => $value) {
                Setting::updateOrCreate(
                    ['key' => $key],
                    ['value' => is_bool($value) ? ($value ? '1' : '0') : $value]
                );
            }

            $this->logActivity('Settings imported', ['count' => count($settings)]);

            DB::commit();

            return redirect()->route('admin.settings')
                ->with('success', count($settings) . ' settings imported successfully!');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                ->with('error', 'Failed to import settings: ' . $e->getMessage());
        }
    }

    /**
     * Reset furniture defaults for all rooms
     */
    public function resetFurnitureDefaults(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'chairs' => 'required|integer|min:0|max:20',
            'desks' => 'required|integer|min:0|max:20',
            'keys' => 'required|integer|min:0|max:10',
            'apply_to_all' => 'sometimes|boolean',
            'confirm' => 'required|accepted',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();

        try {
            if ($request->has('apply_to_all') && $request->apply_to_all) {
                // Apply to all rooms
                Room::query()->update([
                    'number_of_chairs' => $request->chairs,
                    'number_of_desks' => $request->desks,
                    'number_of_keys' => $request->keys,
                    'track_furniture' => true,
                ]);

                $message = "Furniture defaults applied to all rooms successfully!";
            } else {
                // Just update the settings
                Setting::updateOrCreate(
                    ['key' => 'default_chairs_per_room'],
                    ['value' => $request->chairs, 'type' => 'integer']
                );

                Setting::updateOrCreate(
                    ['key' => 'default_desks_per_room'],
                    ['value' => $request->desks, 'type' => 'integer']
                );

                Setting::updateOrCreate(
                    ['key' => 'default_keys_per_room'],
                    ['value' => $request->keys, 'type' => 'integer']
                );

                $message = "Furniture default settings updated successfully!";
            }

            $this->logActivity('Furniture defaults reset', [
                'chairs' => $request->chairs,
                'desks' => $request->desks,
                'keys' => $request->keys,
                'apply_to_all' => $request->has('apply_to_all'),
            ]);

            DB::commit();

            return redirect()->route('admin.settings')
                ->with('success', $message);
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                ->with('error', 'An error occurred while resetting furniture defaults.');
        }
    }
}
