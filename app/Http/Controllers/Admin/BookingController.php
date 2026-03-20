<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Room;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class BookingController extends Controller
{
    /**
     * Display a listing of bookings
     */
    public function index(Request $request)
    {
        $query = Booking::with(['user', 'room.block']);

        // Filter by status
        if ($request->has('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Search by student name or room number
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('registration_number', 'like', "%{$search}%");
                })->orWhereHas('room', function ($roomQuery) use ($search) {
                    $roomQuery->where('room_number', 'like', "%{$search}%");
                });
            });
        }

        $bookings = $query->orderBy('created_at', 'desc')->paginate(15);

        // Get statistics using the new status constants
        $totalBookings = Booking::count();
        $pendingBookings = Booking::where('status', Booking::STATUS_PENDING)->count();
        $approvedBookings = Booking::where('status', Booking::STATUS_APPROVED)->count();
        $confirmedBookings = Booking::whereIn('status', [Booking::STATUS_APPROVED, Booking::STATUS_CONFIRMED])->count();
        $rejectedBookings = Booking::where('status', Booking::STATUS_REJECTED)->count();
        $cancelledBookings = Booking::where('status', Booking::STATUS_CANCELLED)->count();
        $completedBookings = Booking::where('status', Booking::STATUS_COMPLETED)->count();

        // Get booking approval mode from settings
        $approvalMode = Setting::get('booking_approval_mode', 'automatic');

        return view('admin.bookings.index', compact(
            'bookings',
            'totalBookings',
            'pendingBookings',
            'approvedBookings',
            'confirmedBookings',
            'rejectedBookings',
            'cancelledBookings',
            'completedBookings',
            'approvalMode'
        ));
    }

    /**
     * Display the specified booking
     */
    public function show($id)
    {
        $booking = Booking::with(['user', 'room.block'])->findOrFail($id);

        return view('admin.bookings.show', compact('booking'));
    }

    /**
     * Update booking status
     */
    public function updateStatus(Request $request, $id)
    {
        $booking = Booking::with('room')->findOrFail($id);

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:' . implode(',', [
                Booking::STATUS_PENDING,
                Booking::STATUS_APPROVED,
                Booking::STATUS_CONFIRMED,
                Booking::STATUS_REJECTED,
                Booking::STATUS_CANCELLED,
                Booking::STATUS_COMPLETED
            ]),
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator);
        }

        DB::beginTransaction();

        try {
            $oldStatus = $booking->status;
            $newStatus = $request->status;

            // Handle room occupancy changes based on status change
            if (
                in_array($oldStatus, [Booking::STATUS_APPROVED, Booking::STATUS_CONFIRMED]) &&
                $newStatus == Booking::STATUS_CANCELLED
            ) {
                // Cancel approved/confirmed booking - free up room
                $booking->room->decrementOccupants();
            } elseif (
                in_array($oldStatus, [Booking::STATUS_CANCELLED, Booking::STATUS_REJECTED]) &&
                in_array($newStatus, [Booking::STATUS_APPROVED, Booking::STATUS_CONFIRMED])
            ) {
                // Reactivating cancelled/rejected booking - occupy room if available
                if ($booking->room->isAvailable()) {
                    $booking->room->incrementOccupants();
                } else {
                    DB::rollBack();
                    return redirect()->back()
                        ->with('error', 'Cannot approve booking. Room is now full!');
                }
            } elseif (
                $oldStatus == Booking::STATUS_PENDING &&
                in_array($newStatus, [Booking::STATUS_APPROVED, Booking::STATUS_CONFIRMED])
            ) {
                // Approving pending booking
                if ($booking->room->isAvailable()) {
                    $booking->room->incrementOccupants();
                } else {
                    DB::rollBack();
                    return redirect()->back()
                        ->with('error', 'Cannot approve booking. Room is now full!');
                }
            } elseif ($oldStatus == Booking::STATUS_APPROVED && $newStatus == Booking::STATUS_REJECTED) {
                // Rejecting approved booking - free up room
                $booking->room->decrementOccupants();
            }

            $booking->status = $newStatus;
            $booking->save();

            DB::commit();

            $message = 'Booking status updated to ' . ucfirst($newStatus) . ' successfully!';

            return redirect()->route('admin.bookings.show', $booking->id)
                ->with('success', $message);
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                ->with('error', 'An error occurred while updating status. Please try again.');
        }
    }

    /**
     * Bulk approve pending bookings
     */
    public function bulkApprove(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'booking_ids' => 'required|array',
            'booking_ids.*' => 'exists:bookings,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 422);
        }

        DB::beginTransaction();

        try {
            $approved = 0;
            $failed = 0;

            foreach ($request->booking_ids as $id) {
                $booking = Booking::with('room')->find($id);

                if ($booking && $booking->status === Booking::STATUS_PENDING) {
                    if ($booking->room->isAvailable()) {
                        $booking->status = Booking::STATUS_APPROVED;
                        $booking->save();
                        $booking->room->incrementOccupants();
                        $approved++;
                    } else {
                        $failed++;
                    }
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "{$approved} bookings approved successfully. {$failed} failed (room full)."
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['error' => 'An error occurred'], 500);
        }
    }

    /**
     * Bulk reject pending bookings
     */
    public function bulkReject(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'booking_ids' => 'required|array',
            'booking_ids.*' => 'exists:bookings,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 422);
        }

        DB::beginTransaction();

        try {
            $rejected = 0;

            foreach ($request->booking_ids as $id) {
                $booking = Booking::find($id);

                if ($booking && $booking->status === Booking::STATUS_PENDING) {
                    $booking->status = Booking::STATUS_REJECTED;
                    $booking->save();
                    $rejected++;
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "{$rejected} bookings rejected successfully."
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['error' => 'An error occurred'], 500);
        }
    }

    /**
     * Export bookings as CSV
     */
    public function export(Request $request)
    {
        $query = Booking::with(['user', 'room']);

        // Apply filters if provided
        if ($request->has('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }

        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $bookings = $query->orderBy('created_at', 'desc')->get();

        $filename = "bookings_" . date('Y-m-d') . ".csv";
        $handle = fopen('php://output', 'w');

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        // Add headers
        fputcsv($handle, [
            'ID',
            'Student Name',
            'Registration Number',
            'Room',
            'Booking Date',
            'Check In',
            'Check Out',
            'Status',
            'Notes'
        ]);

        // Add data
        foreach ($bookings as $booking) {
            fputcsv($handle, [
                $booking->id,
                $booking->user->name ?? 'Deleted User',
                $booking->user->registration_number ?? 'N/A',
                $booking->room->room_number ?? 'Deleted Room',
                $booking->created_at->format('Y-m-d H:i:s'),
                $booking->check_in_date ? $booking->check_in_date->format('Y-m-d') : 'N/A',
                $booking->check_out_date ? $booking->check_out_date->format('Y-m-d') : 'N/A',
                $booking->status,
                $booking->notes ?? ''
            ]);
        }

        fclose($handle);
        exit;
    }
}
