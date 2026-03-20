<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\Block;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RoomController extends Controller
{
    /**
     * Display a listing of rooms with filters
     */
    public function index(Request $request)
    {
        $query = Room::with('block');

        // Apply search filter
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('room_number', 'like', "%{$search}%")
                    ->orWhereHas('block', function ($blockQuery) use ($search) {
                        $blockQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('code', 'like', "%{$search}%");
                    })
                    ->orWhere('floor', 'like', "%{$search}%");
            });
        }

        // Apply block filter
        if ($request->has('block') && !empty($request->block)) {
            $query->whereHas('block', function ($q) use ($request) {
                $q->where('code', $request->block)
                    ->orWhere('id', $request->block);
            });
        }

        // Apply floor filter
        if ($request->has('floor') && !empty($request->floor)) {
            $query->where('floor', $request->floor);
        }

        // Apply capacity filter
        if ($request->has('capacity') && !empty($request->capacity)) {
            $query->where('capacity', $request->capacity);
        }

        // Apply status filter
        if ($request->has('status') && !empty($request->status)) {
            if ($request->status == 'available') {
                $query->whereColumn('current_occupants', '<', 'capacity');
            } elseif ($request->status == 'full') {
                $query->whereColumn('current_occupants', '=', 'capacity');
            } elseif ($request->status == 'limited') {
                $query->whereRaw('current_occupants > 0 AND current_occupants < capacity');
            }
        }

        // Apply furniture tracking filter
        if ($request->has('track_furniture') && $request->track_furniture !== '') {
            $query->where('track_furniture', $request->track_furniture);
        }

        // Order by block name/code, then floor, then room number
        $rooms = $query->orderBy(
            Block::select('name')
                ->whereColumn('blocks.id', 'rooms.block_id')
                ->orderBy('name')
        )
            ->orderBy('floor')
            ->orderBy('room_number')
            ->paginate(10)
            ->withQueryString();

        // Get all blocks for filter dropdown
        $blocks = Block::orderBy('name')->get(['id', 'name', 'code', 'gender_type']);

        // Get unique floors for filter dropdown
        $floors = Room::whereNotNull('floor')
            ->distinct()
            ->pluck('floor')
            ->filter()
            ->sort()
            ->values()
            ->toArray();

        return view('admin.rooms.index', compact('rooms', 'blocks', 'floors'));
    }

    /**
     * Show form for creating a new room
     */
    public function create(Request $request)
    {
        $defaultCapacity = Setting::get('default_room_capacity', 4);
        $defaultChairsPerRoom = Setting::get('default_chairs_per_room', 4);
        $defaultDesksPerRoom = Setting::get('default_desks_per_room', 4);
        $defaultKeysPerRoom = Setting::get('default_keys_per_room', 2);
        $defaultTrackFurniture = Setting::get('default_track_furniture', true);

        $blocks = Block::orderBy('name')->get();
        $selectedBlockId = $request->get('block_id');

        return view('admin.rooms.form', compact(
            'defaultCapacity',
            'defaultChairsPerRoom',
            'defaultDesksPerRoom',
            'defaultKeysPerRoom',
            'defaultTrackFurniture',
            'blocks',
            'selectedBlockId'
        ));
    }

    /**
     * Store a newly created room
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'room_number' => 'required|string|max:20|unique:rooms',
            'block_id' => 'nullable|exists:blocks,id',
            'capacity' => 'required|integer|min:1|max:10',
            'number_of_chairs' => 'nullable|integer|min:0|max:20',
            'number_of_desks' => 'nullable|integer|min:0|max:20',
            'number_of_keys' => 'nullable|integer|min:0|max:10',
            'track_furniture' => 'sometimes|boolean',
            'floor' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'is_active' => 'sometimes|boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Get default values from settings if not provided
        $trackFurniture = $request->has('track_furniture') ? true : false;

        Room::create([
            'room_number' => $request->room_number,
            'block_id' => $request->block_id,
            'capacity' => $request->capacity,
            'number_of_chairs' => $trackFurniture ? ($request->number_of_chairs ?? 0) : 0,
            'number_of_desks' => $trackFurniture ? ($request->number_of_desks ?? 0) : 0,
            'number_of_keys' => $trackFurniture ? ($request->number_of_keys ?? 0) : 0,
            'track_furniture' => $trackFurniture,
            'current_occupants' => 0,
            'floor' => $request->floor,
            'description' => $request->description,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Room created successfully!');
    }

    /**
     * Display the specified room
     */
    public function show($id)
    {
        $room = Room::with(['block', 'bookings.user'])->findOrFail($id);

        // Calculate furniture statistics
        $furnitureStats = [
            'total_chairs' => $room->number_of_chairs,
            'total_desks' => $room->number_of_desks,
            'total_keys' => $room->number_of_keys,
            'chairs_per_student' => $room->current_occupants > 0 ? round($room->number_of_chairs / $room->current_occupants, 1) : $room->number_of_chairs,
            'desks_per_student' => $room->current_occupants > 0 ? round($room->number_of_desks / $room->current_occupants, 1) : $room->number_of_desks,
        ];

        return view('admin.rooms.show', compact('room', 'furnitureStats'));
    }

    /**
     * Show form for editing room
     */
    public function edit($id)
    {
        $room = Room::findOrFail($id);
        $defaultCapacity = Setting::get('default_room_capacity', 4);
        $defaultChairsPerRoom = Setting::get('default_chairs_per_room', 4);
        $defaultDesksPerRoom = Setting::get('default_desks_per_room', 4);
        $defaultKeysPerRoom = Setting::get('default_keys_per_room', 2);

        $blocks = Block::orderBy('name')->get();

        return view('admin.rooms.form', compact(
            'room',
            'defaultCapacity',
            'defaultChairsPerRoom',
            'defaultDesksPerRoom',
            'defaultKeysPerRoom',
            'blocks'
        ));
    }

    /**
     * Update the specified room
     */
    public function update(Request $request, $id)
    {
        $room = Room::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'room_number' => 'required|string|max:20|unique:rooms,room_number,' . $id,
            'block_id' => 'nullable|exists:blocks,id',
            'capacity' => 'required|integer|min:1|max:10',
            'number_of_chairs' => 'nullable|integer|min:0|max:20',
            'number_of_desks' => 'nullable|integer|min:0|max:20',
            'number_of_keys' => 'nullable|integer|min:0|max:10',
            'track_furniture' => 'sometimes|boolean',
            'current_occupants' => 'required|integer|min:0|max:' . $request->capacity,
            'floor' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'is_active' => 'sometimes|boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $trackFurniture = $request->has('track_furniture') ? true : false;

        $room->update([
            'room_number' => $request->room_number,
            'block_id' => $request->block_id,
            'capacity' => $request->capacity,
            'number_of_chairs' => $trackFurniture ? ($request->number_of_chairs ?? 0) : 0,
            'number_of_desks' => $trackFurniture ? ($request->number_of_desks ?? 0) : 0,
            'number_of_keys' => $trackFurniture ? ($request->number_of_keys ?? 0) : 0,
            'track_furniture' => $trackFurniture,
            'current_occupants' => $request->current_occupants,
            'floor' => $request->floor,
            'description' => $request->description,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Room updated successfully!');
    }

    /**
     * Remove the specified room
     */
    public function destroy($id)
    {
        $room = Room::findOrFail($id);

        // Check if room has active bookings
        if ($room->bookings()->whereIn('status', ['pending', 'approved', 'confirmed'])->exists()) {
            return redirect()->route('admin.rooms.index')
                ->with('error', 'Cannot delete room with active bookings!');
        }

        $room->delete();

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Room deleted successfully!');
    }

    /**
     * Bulk create rooms for a block
     */
    public function bulkCreate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'block_id' => 'required|exists:blocks,id',
            'room_numbers' => 'required|array',
            'room_numbers.*' => 'required|string|unique:rooms,room_number',
            'capacity' => 'required|integer|min:1|max:10',
            'number_of_chairs' => 'nullable|integer|min:0|max:20',
            'number_of_desks' => 'nullable|integer|min:0|max:20',
            'number_of_keys' => 'nullable|integer|min:0|max:10',
            'track_furniture' => 'sometimes|boolean',
            'floor' => 'nullable|string|max:50',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $trackFurniture = $request->has('track_furniture') ? true : false;
        $created = 0;
        $errors = [];

        foreach ($request->room_numbers as $roomNumber) {
            try {
                Room::create([
                    'room_number' => $roomNumber,
                    'block_id' => $request->block_id,
                    'capacity' => $request->capacity,
                    'number_of_chairs' => $trackFurniture ? ($request->number_of_chairs ?? 0) : 0,
                    'number_of_desks' => $trackFurniture ? ($request->number_of_desks ?? 0) : 0,
                    'number_of_keys' => $trackFurniture ? ($request->number_of_keys ?? 0) : 0,
                    'track_furniture' => $trackFurniture,
                    'current_occupants' => 0,
                    'floor' => $request->floor,
                    'is_active' => true,
                ]);
                $created++;
            } catch (\Exception $e) {
                $errors[] = "Failed to create room {$roomNumber}: " . $e->getMessage();
            }
        }

        if (count($errors) > 0) {
            return redirect()->route('admin.rooms.index')
                ->with('warning', "{$created} rooms created successfully. However, " . count($errors) . " errors occurred.")
                ->with('errors_detail', $errors);
        }

        return redirect()->route('admin.rooms.index')
            ->with('success', "{$created} rooms created successfully!");
    }

    /**
     * Update furniture for multiple rooms at once
     */
    public function bulkUpdateFurniture(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'room_ids' => 'required|array',
            'room_ids.*' => 'exists:rooms,id',
            'number_of_chairs' => 'nullable|integer|min:0|max:20',
            'number_of_desks' => 'nullable|integer|min:0|max:20',
            'number_of_keys' => 'nullable|integer|min:0|max:10',
            'track_furniture' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 422);
        }

        $updated = 0;
        foreach ($request->room_ids as $roomId) {
            $room = Room::find($roomId);
            if ($room) {
                $room->track_furniture = $request->track_furniture;

                if ($request->track_furniture) {
                    if ($request->has('number_of_chairs')) {
                        $room->number_of_chairs = $request->number_of_chairs;
                    }
                    if ($request->has('number_of_desks')) {
                        $room->number_of_desks = $request->number_of_desks;
                    }
                    if ($request->has('number_of_keys')) {
                        $room->number_of_keys = $request->number_of_keys;
                    }
                } else {
                    $room->number_of_chairs = 0;
                    $room->number_of_desks = 0;
                    $room->number_of_keys = 0;
                }

                $room->save();
                $updated++;
            }
        }

        return response()->json([
            'success' => true,
            'message' => "Furniture settings updated for {$updated} rooms."
        ]);
    }

    /**
     * Export rooms list as CSV
     */
    public function export(Request $request)
    {
        $query = Room::with('block');

        // Apply filters if provided
        if ($request->has('block') && !empty($request->block)) {
            $query->whereHas('block', function ($q) use ($request) {
                $q->where('id', $request->block);
            });
        }

        $rooms = $query->orderBy('room_number')->get();

        $filename = "rooms_" . date('Y-m-d') . ".csv";
        $handle = fopen('php://output', 'w');

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        // Add headers
        fputcsv($handle, [
            'Room Number',
            'Block',
            'Floor',
            'Capacity',
            'Current Occupants',
            'Beds Left',
            'Chairs',
            'Desks',
            'Keys',
            'Track Furniture',
            'Status',
            'Active',
            'Created At'
        ]);

        // Add data
        foreach ($rooms as $room) {
            fputcsv($handle, [
                $room->room_number,
                $room->block ? $room->block->name : 'N/A',
                $room->floor ?? 'N/A',
                $room->capacity,
                $room->current_occupants,
                $room->beds_left,
                $room->number_of_chairs,
                $room->number_of_desks,
                $room->number_of_keys,
                $room->track_furniture ? 'Yes' : 'No',
                $room->status,
                $room->is_active ? 'Yes' : 'No',
                $room->created_at->format('Y-m-d H:i:s')
            ]);
        }

        fclose($handle);
        exit;
    }

    /**
     * Duplicate a room (for creating similar rooms)
     */
    public function duplicate($id)
    {
        $room = Room::findOrFail($id);

        // Find next available room number
        $baseNumber = $room->room_number;
        $counter = 1;

        while (Room::where('room_number', $baseNumber . '-' . $counter)->exists()) {
            $counter++;
        }

        $newRoomNumber = $baseNumber . '-' . $counter;

        $newRoom = Room::create([
            'room_number' => $newRoomNumber,
            'block_id' => $room->block_id,
            'capacity' => $room->capacity,
            'number_of_chairs' => $room->number_of_chairs,
            'number_of_desks' => $room->number_of_desks,
            'number_of_keys' => $room->number_of_keys,
            'track_furniture' => $room->track_furniture,
            'current_occupants' => 0,
            'floor' => $room->floor,
            'description' => $room->description . ' (Copy)',
            'is_active' => $room->is_active,
        ]);

        return redirect()->route('admin.rooms.edit', $newRoom->id)
            ->with('success', 'Room duplicated successfully! You can now edit the new room.');
    }

    /**
     * Toggle furniture tracking for a room
     */
    public function toggleFurniture($id)
    {
        $room = Room::findOrFail($id);
        $room->track_furniture = !$room->track_furniture;

        if (!$room->track_furniture) {
            $room->number_of_chairs = 0;
            $room->number_of_desks = 0;
            $room->number_of_keys = 0;
        }

        $room->save();

        return redirect()->back()
            ->with('success', 'Furniture tracking ' . ($room->track_furniture ? 'enabled' : 'disabled') . ' for this room.');
    }
}
