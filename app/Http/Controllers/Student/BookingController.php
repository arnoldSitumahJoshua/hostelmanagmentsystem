<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\Booking;
use App\Models\Setting;
use App\Models\Block;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    /**
     * Show student bookings
     */
    public function index()
    {
        $user = Auth::user();

        $bookings = Booking::with('room.block')
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // Check if user has an active booking (pending or approved)
        $hasActiveBooking = Booking::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'approved', 'confirmed'])
            ->exists();

        $activeBooking = $hasActiveBooking ? Booking::with('room')
            ->where('user_id', $user->id)
            ->whereIn('status', ['pending', 'approved', 'confirmed'])
            ->first() : null;

        return view('student.bookings.index', compact('bookings', 'hasActiveBooking', 'activeBooking'));
    }

    /**
     * Book a room
     */
    public function book(Request $request, $roomId)
    {
        $room = Room::with('block')->findOrFail($roomId);
        $user = Auth::user();

        // Check if room is available
        if (!$room->isAvailable()) {
            return redirect()->back()
                ->with('error', 'This room is not available for booking.');
        }

        // Check if room is in gender-appropriate block
        $isGenderAppropriate = $this->checkGenderAppropriate($room->block, $user->gender);
        if (!$isGenderAppropriate) {
            return redirect()->back()
                ->with('error', 'This room is not available for your gender.');
        }

        // Check if student already has an active booking
        $hasActiveBooking = Booking::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'approved', 'confirmed'])
            ->exists();

        if ($hasActiveBooking) {
            $activeBooking = Booking::with('room')
                ->where('user_id', $user->id)
                ->whereIn('status', ['pending', 'approved', 'confirmed'])
                ->first();

            return redirect()->back()
                ->with('error', 'You already have an active booking for Room ' .
                    ($activeBooking->room->room_number ?? 'unknown') .
                    '. Please cancel it first to book another room.');
        }

        // Get booking approval mode from settings
        $approvalMode = Setting::get('booking_approval_mode', 'automatic');

        // Determine initial status based on approval mode
        $initialStatus = $approvalMode === 'automatic' ? 'confirmed' : 'pending';

        // Use transaction to ensure data consistency
        DB::beginTransaction();

        try {
            // Double-check again within transaction to prevent race conditions
            $existingBooking = Booking::where('user_id', $user->id)
                ->whereIn('status', ['pending', 'approved', 'confirmed'])
                ->lockForUpdate()
                ->first();

            if ($existingBooking) {
                DB::rollBack();
                return redirect()->back()
                    ->with('error', 'You already have an active booking. Please cancel it first.');
            }

            // Create booking
            $booking = Booking::create([
                'user_id' => $user->id,
                'room_id' => $room->id,
                'status' => $initialStatus,
                'check_in_date' => now()->addDay(),
                'check_out_date' => now()->addDays(Setting::get('min_booking_days', 30)),
                'notes' => $request->notes,
            ]);

            // Only increment occupants if booking is automatically confirmed
            if ($initialStatus === 'confirmed') {
                $room->incrementOccupants();
            }

            DB::commit();

            if ($initialStatus === 'pending') {
                return redirect()->route('student.bookings')
                    ->with('success', 'Booking request submitted successfully! Your booking is pending approval.');
            } else {
                return redirect()->route('student.booking.confirmation', $booking->id)
                    ->with('success', 'Room booked successfully!');
            }
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                ->with('error', 'An error occurred while booking. Please try again.');
        }
    }

    /**
     * Check if block is appropriate for user's gender
     */
    private function checkGenderAppropriate($block, $userGender)
    {
        if (!$block) {
            return true; // If no block assigned, allow (backward compatibility)
        }

        if ($userGender === 'male' && in_array($block->gender_type, ['male', 'mixed'])) {
            return true;
        } elseif ($userGender === 'female' && in_array($block->gender_type, ['female', 'mixed'])) {
            return true;
        } elseif ($userGender === 'other' && $block->gender_type === 'mixed') {
            return true;
        }

        return false;
    }

    /**
     * Show booking confirmation
     */
    public function confirmation($id)
    {
        $booking = Booking::with('room.block', 'user')
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        return view('student.bookings.confirmation', compact('booking'));
    }

    /**
     * Cancel booking
     */
    public function cancel($id)
    {
        $booking = Booking::where('user_id', Auth::id())
            ->whereIn('status', ['pending', 'approved', 'confirmed'])
            ->findOrFail($id);

        DB::beginTransaction();

        try {
            // Update booking status
            $booking->status = 'cancelled';
            $booking->save();

            // Decrement room occupants only if it was confirmed/approved
            if (in_array($booking->getOriginal('status'), ['confirmed', 'approved'])) {
                $booking->room->decrementOccupants();
            }

            DB::commit();

            return redirect()->route('student.bookings')
                ->with('success', 'Booking cancelled successfully! You can now book another room.');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                ->with('error', 'An error occurred while cancelling. Please try again.');
        }
    }
}
