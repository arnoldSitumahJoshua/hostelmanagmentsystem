<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Block;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class BlockController extends Controller
{
    /**
     * Display a listing of blocks
     */
    public function index(Request $request)
    {
        $query = Block::withCount('rooms');

        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->has('status') && !empty($request->status)) {
            $query->where('status', $request->status);
        }

        // Filter by gender type
        if ($request->has('gender_type') && !empty($request->gender_type)) {
            $query->where('gender_type', $request->gender_type);
        }

        $blocks = $query->orderBy('order')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.blocks.index', compact('blocks'));
    }

    /**
     * Show form for creating a new block
     */
    public function create()
    {
        return view('admin.blocks.form');
    }

    /**
     * Store a newly created block
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:blocks',
            'code' => 'required|string|max:50|unique:blocks',
            'description' => 'nullable|string',
            'total_floors' => 'required|integer|min:1|max:20',
            'rooms_per_floor' => 'nullable|integer|min:1|max:50',
            'status' => 'required|in:active,inactive,maintenance',
            'gender_type' => 'required|in:male,female,mixed',
            'location' => 'nullable|string|max:255',
            'order' => 'nullable|integer|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        Block::create([
            'name' => $request->name,
            'code' => strtoupper($request->code),
            'description' => $request->description,
            'total_floors' => $request->total_floors,
            'rooms_per_floor' => $request->rooms_per_floor,
            'status' => $request->status,
            'gender_type' => $request->gender_type, // Make sure this is being saved
            'location' => $request->location,
            'order' => $request->order ?? 0,
        ]);

        return redirect()->route('admin.blocks.index')
            ->with('success', 'Block created successfully!');
    }

    /**
     * Display the specified block
     */
    public function show($id)
    {
        $block = Block::with(['rooms' => function ($query) {
            $query->orderBy('floor')->orderBy('room_number');
        }])->findOrFail($id);

        $stats = [
            'total_rooms' => $block->rooms->count(),
            'active_rooms' => $block->rooms->where('is_active', true)->count(),
            'available_rooms' => $block->rooms->filter(function ($room) {
                return $room->isAvailable();
            })->count(),
            'full_rooms' => $block->rooms->filter(function ($room) {
                return $room->beds_left == 0;
            })->count(),
            'total_capacity' => $block->total_capacity,
            'current_occupants' => $block->current_occupants,
            'available_beds' => $block->available_beds,
            'occupancy_percentage' => $block->occupancy_percentage,
        ];

        return view('admin.blocks.show', compact('block', 'stats'));
    }

    /**
     * Show form for editing block
     */
    public function edit($id)
    {
        $block = Block::findOrFail($id);
        return view('admin.blocks.form', compact('block'));
    }

    /**
     * Update the specified block
     */
    public function update(Request $request, $id)
    {
        $block = Block::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:blocks,name,' . $id,
            'code' => 'required|string|max:50|unique:blocks,code,' . $id,
            'description' => 'nullable|string',
            'total_floors' => 'required|integer|min:1|max:20',
            'rooms_per_floor' => 'nullable|integer|min:1|max:50',
            'status' => 'required|in:active,inactive,maintenance',
            'gender_type' => 'required|in:male,female,mixed', // Make sure validation includes this
            'location' => 'nullable|string|max:255',
            'order' => 'nullable|integer|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $block->update([
            'name' => $request->name,
            'code' => strtoupper($request->code),
            'description' => $request->description,
            'total_floors' => $request->total_floors,
            'rooms_per_floor' => $request->rooms_per_floor,
            'status' => $request->status,
            'gender_type' => $request->gender_type, // Make sure this is being updated
            'location' => $request->location,
            'order' => $request->order ?? 0,
        ]);

        return redirect()->route('admin.blocks.index')
            ->with('success', 'Block updated successfully!');
    }

    /**
     * Remove the specified block
     */
    public function destroy($id)
    {
        $block = Block::findOrFail($id);

        // Check if block has rooms
        if ($block->rooms()->count() > 0) {
            return redirect()->route('admin.blocks.index')
                ->with('error', 'Cannot delete block with existing rooms! Move or delete rooms first.');
        }

        $block->delete();

        return redirect()->route('admin.blocks.index')
            ->with('success', 'Block deleted successfully!');
    }

    /**
     * Update block status (quick action)
     */
    public function updateStatus(Request $request, $id)
    {
        $block = Block::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:active,inactive,maintenance',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 422);
        }

        $block->status = $request->status;
        $block->save();

        if ($request->ajax()) {
            return response()->json(['success' => true, 'status' => $block->status]);
        }

        return redirect()->route('admin.blocks.index')
            ->with('success', 'Block status updated successfully!');
    }

    /**
     * Generate missing rooms for a block
     */
    public function generateRooms(Request $request, $id)
    {
        $block = Block::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'room_numbers' => 'required|array',
            'room_numbers.*' => 'required|string|unique:rooms,room_number',
            'default_capacity' => 'required|integer|min:1|max:10',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();

        try {
            $created = 0;
            foreach ($request->room_numbers as $roomNumber) {
                // Extract floor from room number (e.g., A101 -> 1st Floor)
                $floor = '1st Floor'; // Default
                if (preg_match('/(\d)/', $roomNumber, $matches)) {
                    $floorNum = $matches[1];
                    $floor = $floorNum == 1 ? 'Ground Floor' : $floorNum . 'th Floor';
                }

                Room::create([
                    'room_number' => $roomNumber,
                    'block_id' => $block->id,
                    'capacity' => $request->default_capacity,
                    'current_occupants' => 0,
                    'floor' => $floor,
                    'is_active' => true,
                ]);
                $created++;
            }

            DB::commit();

            return redirect()->route('admin.blocks.show', $block->id)
                ->with('success', "{$created} rooms generated successfully!");
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Error generating rooms: ' . $e->getMessage());
        }
    }
}
