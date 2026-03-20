<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\Block;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoomController extends Controller
{
    /**
     * Show available rooms with filters
     */
    public function available(Request $request)
    {
        $user = Auth::user();

        // Start query for available rooms
        $query = Room::with('block')->available();

        // Filter by gender-appropriate blocks
        $query->whereHas('block', function ($q) use ($user) {
            $q->where('status', 'active'); // Only active blocks

            if ($user->gender === 'male') {
                $q->whereIn('gender_type', ['male', 'mixed']);
            } elseif ($user->gender === 'female') {
                $q->whereIn('gender_type', ['female', 'mixed']);
            } else {
                $q->where('gender_type', 'mixed');
            }
        });

        // Apply block filter (using block ID for precision)
        if ($request->has('block') && !empty($request->block) && $request->block !== 'all') {
            $query->whereHas('block', function ($q) use ($request) {
                $q->where('id', $request->block);
            });
        }

        // Apply floor filter
        if ($request->has('floor') && !empty($request->floor) && $request->floor !== 'all') {
            $query->where('floor', $request->floor);
        }

        // Apply capacity filter
        if ($request->has('capacity') && !empty($request->capacity) && $request->capacity !== 'all') {
            $query->where('capacity', $request->capacity);
        }

        // Get all available rooms with filters
        $availableRooms = $query->orderBy(
            Block::select('name')
                ->whereColumn('blocks.id', 'rooms.block_id')
        )
            ->orderBy('floor')
            ->orderBy('room_number')
            ->paginate(10)
            ->withQueryString();

        // Get blocks for filter dropdown (only gender-appropriate blocks)
        $blocks = Block::where('status', 'active')
            ->forGender($user->gender)
            ->orderBy('name')
            ->get(['id', 'name', 'code', 'gender_type']);

        // Get unique floors for filter dropdown
        $floors = Room::whereHas('block', function ($q) use ($user) {
            $q->where('status', 'active');
            if ($user->gender === 'male') {
                $q->whereIn('gender_type', ['male', 'mixed']);
            } elseif ($user->gender === 'female') {
                $q->whereIn('gender_type', ['female', 'mixed']);
            } else {
                $q->where('gender_type', 'mixed');
            }
        })
            ->whereNotNull('floor')
            ->distinct()
            ->pluck('floor')
            ->filter()
            ->sort()
            ->values()
            ->toArray();

        // Check if user has active booking
        $hasActiveBooking = false;
        $activeBooking = null;

        if ($user) {
            $hasActiveBooking = Booking::userHasActiveBooking($user->id);
            $activeBooking = $hasActiveBooking ? Booking::getUserActiveBooking($user->id) : null;
        }

        return view('student.rooms.available', compact(
            'availableRooms',
            'hasActiveBooking',
            'activeBooking',
            'blocks',
            'floors'
        ));
    }

    /**
     * Show available rooms in card view
     */
    public function cardView(Request $request)
    {
        $user = Auth::user();

        // Same filtering logic as available() method
        $query = Room::with('block')->available();

        // Apply gender filtering
        $query->whereHas('block', function ($q) use ($user) {
            $q->where('status', 'active');
            if ($user->gender === 'male') {
                $q->whereIn('gender_type', ['male', 'mixed']);
            } elseif ($user->gender === 'female') {
                $q->whereIn('gender_type', ['female', 'mixed']);
            } else {
                $q->where('gender_type', 'mixed');
            }
        });

        // Apply filters
        if ($request->has('block') && !empty($request->block) && $request->block !== 'all') {
            $query->whereHas('block', fn($q) => $q->where('id', $request->block));
        }

        if ($request->has('floor') && !empty($request->floor) && $request->floor !== 'all') {
            $query->where('floor', $request->floor);
        }

        if ($request->has('capacity') && !empty($request->capacity) && $request->capacity !== 'all') {
            $query->where('capacity', $request->capacity);
        }

        $availableRooms = $query->orderBy('room_number')->paginate(12)->withQueryString();

        $blocks = Block::where('status', 'active')->forGender($user->gender)->orderBy('name')->get();
        $floors = Room::whereHas('block', fn($q) => $q->forGender($user->gender))->distinct()->pluck('floor')->filter()->sort()->values()->toArray();

        $hasActiveBooking = Booking::userHasActiveBooking($user->id);
        $activeBooking = $hasActiveBooking ? Booking::getUserActiveBooking($user->id) : null;

        return view('student.rooms.card-view', compact('availableRooms', 'blocks', 'floors', 'hasActiveBooking', 'activeBooking'));
    }

    /**
     * Show room details
     */
    public function show($id)
    {
        $room = Room::with('block')->findOrFail($id);
        $user = Auth::user();

        // Check if room is in a gender-appropriate block
        $isGenderAppropriate = false;
        if ($user->gender === 'male' && in_array($room->block->gender_type, ['male', 'mixed'])) {
            $isGenderAppropriate = true;
        } elseif ($user->gender === 'female' && in_array($room->block->gender_type, ['female', 'mixed'])) {
            $isGenderAppropriate = true;
        } elseif ($user->gender === 'other' && $room->block->gender_type === 'mixed') {
            $isGenderAppropriate = true;
        }

        // If not gender appropriate, redirect with error
        if (!$isGenderAppropriate) {
            return redirect()->route('student.rooms.available')
                ->with('error', 'This room is not available for your gender.');
        }

        // Check if user has active booking
        $hasActiveBooking = false;
        $activeBooking = null;

        if ($user) {
            $hasActiveBooking = Booking::userHasActiveBooking($user->id);
            $activeBooking = $hasActiveBooking ? Booking::getUserActiveBooking($user->id) : null;
        }

        return view('student.rooms.show', compact('room', 'hasActiveBooking', 'activeBooking'));
    }
}
