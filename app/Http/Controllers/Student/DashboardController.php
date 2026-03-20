<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    /**
     * Show student dashboard
     */
    public function index()
    {
        $user = User::find(Auth::id());

        // Get statistics
        $availableRoomsCount = Room::available()->count();
        $myBookingsCount = Booking::where('user_id', $user->id)->count();
        $totalRooms = Room::count();

        // Calculate total beds remaining across all rooms
        $totalBedsRemaining = Room::sum('capacity') - Room::sum('current_occupants');

        // Get available rooms for display
        $availableRooms = Room::available()
            ->orderBy('room_number')
            ->limit(5)
            ->get();

        // Check if user has active booking
        $hasActiveBooking = Booking::userHasActiveBooking($user->id);
        $activeBooking = $hasActiveBooking ? Booking::getUserActiveBooking($user->id) : null;

        // Get monthly bookings data for chart
        $monthlyBookings = $this->getMonthlyBookingsData($user->id);

        return view('student.dashboard', compact(
            'availableRoomsCount',
            'myBookingsCount',
            'totalBedsRemaining',
            'totalRooms',
            'availableRooms',
            'monthlyBookings',
            'hasActiveBooking',
            'activeBooking'
        ));
    }

    /**
     * Show student profile
     */
    public function profile()
    {
        $user = User::find(Auth::id());
        $bookingsCount = Booking::where('user_id', $user->id)->count();
        $hasActiveBooking = Booking::userHasActiveBooking($user->id);
        $activeBooking = $hasActiveBooking ? Booking::getUserActiveBooking($user->id) : null;

        return view('student.profile', compact('user', 'bookingsCount', 'hasActiveBooking', 'activeBooking'));
    }

    /**
     * Update student profile
     */
    public function updateProfile(Request $request)
    {
        $user = User::find(Auth::id());

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'current_password' => 'nullable|required_with:new_password|string',
            'new_password' => 'nullable|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Update basic info
        $user->name = $request->name;
        $user->phone = $request->phone;
        $user->address = $request->address;

        // Update password if provided
        if ($request->filled('new_password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return redirect()->back()
                    ->withErrors(['current_password' => 'Current password is incorrect'])
                    ->withInput();
            }

            $user->password = Hash::make($request->new_password);
        }

        $user->save();

        return redirect()->route('student.profile')
            ->with('success', 'Profile updated successfully!');
    }

    /**
     * Upload profile avatar
     */
    public function uploadAvatar(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = User::find(Auth::id());

        // Delete old avatar if exists
        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }

        // Upload new avatar
        $avatarPath = $request->file('avatar')->store('avatars', 'public');
        $user->avatar = $avatarPath;
        $user->save();

        return redirect()->route('student.profile')
            ->with('success', 'Profile photo uploaded successfully!');
    }

    /**
     * Remove profile avatar
     */
    public function removeAvatar()
    {
        $user = User::find(Auth::id());

        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
            $user->avatar = null;
            $user->save();
        }

        return redirect()->route('student.profile')
            ->with('success', 'Profile photo removed successfully!');
    }

    /**
     * Get monthly bookings data for chart
     */
    private function getMonthlyBookingsData($userId)
    {
        $months = [];
        $year = now()->year;

        for ($i = 1; $i <= 12; $i++) {
            $months[] = Booking::where('user_id', $userId)
                ->whereYear('created_at', $year)
                ->whereMonth('created_at', $i)
                ->count();
        }

        return $months;
    }
}