<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\User;
use App\Models\Booking;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Show admin dashboard
     */
    public function index()
    {
        // Statistics
        $totalRooms = Room::count();
        $totalStudents = User::where('is_admin', false)->count();
        $totalBookings = Booking::count();
        $fullRooms = Room::full()->count();

        // Room occupancy statistics
        $availableRooms = Room::available()->count();
        $partiallyOccupied = Room::where('current_occupants', '>', 0)
            ->whereColumn('current_occupants', '<', 'capacity')
            ->count();

        // Recent bookings
        $recentBookings = Booking::with(['user', 'room'])
            ->orderBy('created_at', 'desc')
            ->limit(8)
            ->get();

        // Monthly bookings data for chart
        $monthlyBookings = $this->getMonthlyBookingsData();

        return view('admin.dashboard', compact(
            'totalRooms',
            'totalStudents',
            'totalBookings',
            'fullRooms',
            'availableRooms',
            'partiallyOccupied',
            'recentBookings',
            'monthlyBookings'
        ));
    }

    /**
     * Get monthly bookings data for chart
     */
    private function getMonthlyBookingsData()
    {
        $months = [];
        $year = now()->year;

        for ($i = 1; $i <= 12; $i++) {
            $months[] = Booking::whereYear('created_at', $year)
                ->whereMonth('created_at', $i)
                ->count();
        }

        return $months;
    }
}
