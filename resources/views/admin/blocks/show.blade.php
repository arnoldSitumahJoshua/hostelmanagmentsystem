@extends('layouts.app')

@section('title', 'Block Details - Hostel Management System')

@section('content')
<div class="mb-3">
    <h1 class="h3 d-inline align-middle">Block Details: {{ $block->name }} ({{ $block->code }})</h1>
    <a href="{{ route('admin.blocks.index') }}" class="btn btn-secondary float-end">
        <i class="align-middle" data-feather="arrow-left"></i> Back to Blocks
    </a>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Block Information</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th>Name:</th>
                        <td><strong>{{ $block->name }}</strong></td>
                    </tr>
                    <tr>
                        <th>Code:</th>
                        <td><span class="badge bg-info">{{ $block->code }}</span></td>
                    </tr>
                    <tr>
                        <th>Location:</th>
                        <td>{{ $block->location ?? 'Not specified' }}</td>
                    </tr>
                    <tr>
                        <th>Total Floors:</th>
                        <td>{{ $block->total_floors }}</td>
                    </tr>
                    <tr>
                        <th>Rooms/Floor:</th>
                        <td>{{ $block->rooms_per_floor ?? 'Variable' }}</td>
                    </tr>
                    <tr>
                        <th>Gender Type:</th>
                        <td>
                            @if($block->gender_type == 'male')
                                <span class="badge bg-info">Male Only</span>
                            @elseif($block->gender_type == 'female')
                                <span class="badge bg-success">Female Only</span>
                            @elseif($block->gender_type == 'mixed')
                                <span class="badge bg-secondary">Mixed (All Genders)</span>
                            @else
                                <span class="badge bg-light">Not Set</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Status:</th>
                        <td>
                            @if($block->status == 'active')
                                <span class="badge bg-success">Active</span>
                            @elseif($block->status == 'inactive')
                                <span class="badge bg-secondary">Inactive</span>
                            @elseif($block->status == 'maintenance')
                                <span class="badge bg-warning">Maintenance</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Display Order:</th>
                        <td>{{ $block->order ?? 0 }}</td>
                    </tr>
                    <tr>
                        <th>Created:</th>
                        <td>{{ $block->created_at->format('d M Y') }}</td>
                    </tr>
                    <tr>
                        <th>Last Updated:</th>
                        <td>{{ $block->updated_at->format('d M Y') }}</td>
                    </tr>
                </table>
                
                <div class="mt-3 d-flex gap-2">
                    <a href="{{ route('admin.blocks.edit', $block->id) }}" class="btn btn-primary">
                        <i class="align-middle me-2" data-feather="edit-2"></i> Edit Block
                    </a>
                    <button type="button" class="btn btn-warning" onclick="updateStatus({{ $block->id }}, '{{ $block->status }}')">
                        <i class="align-middle me-2" data-feather="refresh-cw"></i> Change Status
                    </button>
                </div>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0">Description</h5>
            </div>
            <div class="card-body">
                <p>{{ $block->description ?? 'No description available.' }}</p>
            </div>
        </div>

        @if($block->rooms_per_floor)
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0">Expected Room Numbers</h5>
            </div>
            <div class="card-body">
                @php
                    $expectedRooms = $block->expected_room_numbers;
                    $missingRooms = $block->missing_rooms;
                @endphp
                
                @if(count($expectedRooms) > 0)
                    <p><strong>Total Expected:</strong> {{ count($expectedRooms) }} rooms</p>
                    
                    @if(count($missingRooms) > 0)
                        <div class="alert alert-warning">
                            <i class="align-middle me-2" data-feather="alert-triangle"></i>
                            <strong>{{ count($missingRooms) }} missing rooms</strong>
                            <button class="btn btn-sm btn-outline-warning mt-2" type="button" data-bs-toggle="collapse" data-bs-target="#missingRoomsList">
                                Show Missing Rooms
                            </button>
                            <div class="collapse mt-2" id="missingRoomsList">
                                <div class="card card-body bg-light p-2">
                                    @foreach($missingRooms as $room)
                                        <span class="badge bg-danger mb-1">{{ $room }}</span>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="alert alert-success">
                            <i class="align-middle me-2" data-feather="check-circle"></i>
                            All expected rooms are created!
                        </div>
                    @endif
                @endif
            </div>
        </div>
        @endif
    </div>
    
    <div class="col-md-8">
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Statistics</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless">
                            <tr>
                                <th>Total Rooms:</th>
                                <td><span class="badge bg-info">{{ $stats['total_rooms'] }}</span></td>
                            </tr>
                            <tr>
                                <th>Active Rooms:</th>
                                <td><span class="badge bg-success">{{ $stats['active_rooms'] }}</span></td>
                            </tr>
                            <tr>
                                <th>Available Rooms:</th>
                                <td><span class="badge bg-primary">{{ $stats['available_rooms'] }}</span></td>
                            </tr>
                            <tr>
                                <th>Full Rooms:</th>
                                <td><span class="badge bg-danger">{{ $stats['full_rooms'] }}</span></td>
                            </tr>
                            <tr>
                                <th>Total Capacity:</th>
                                <td>{{ $stats['total_capacity'] }} beds</td>
                            </tr>
                            <tr>
                                <th>Current Occupants:</th>
                                <td>{{ $stats['current_occupants'] }}</td>
                            </tr>
                            <tr>
                                <th>Available Beds:</th>
                                <td>
                                    <span class="badge {{ $stats['available_beds'] > 0 ? 'bg-success' : 'bg-danger' }}" style="font-size: 1rem;">
                                        {{ $stats['available_beds'] }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Occupancy Rate:</th>
                                <td>
                                    <div class="progress" style="height: 10px;">
                                        @php
                                            $percentage = $stats['occupancy_percentage'];
                                            $progressClass = $percentage > 80 ? 'bg-danger' : ($percentage > 50 ? 'bg-warning' : 'bg-success');
                                        @endphp
                                        <div class="progress-bar {{ $progressClass }}" 
                                             role="progressbar" 
                                             style="width: {{ $percentage }}%;" 
                                             aria-valuenow="{{ $percentage }}" 
                                             aria-valuemin="0" 
                                             aria-valuemax="100">
                                        </div>
                                    </div>
                                    <small class="text-muted">{{ $percentage }}% full</small>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="{{ route('admin.rooms.create', ['block_id' => $block->id]) }}" class="btn btn-primary">
                                <i class="align-middle me-2" data-feather="plus"></i> Add Room to this Block
                            </a>
                            <a href="{{ route('admin.rooms.index', ['block' => $block->code]) }}" class="btn btn-outline-primary">
                                <i class="align-middle me-2" data-feather="grid"></i> View All Rooms in Block
                            </a>
                            <button type="button" class="btn btn-outline-info" onclick="generateRooms({{ $block->id }})">
                                <i class="align-middle me-2" data-feather="layers"></i> Generate Missing Rooms
                            </button>
                            <button type="button" class="btn btn-outline-warning" onclick="updateStatus({{ $block->id }}, '{{ $block->status }}')">
                                <i class="align-middle me-2" data-feather="refresh-cw"></i> Change Status
                            </button>
                        </div>
                    </div>
                </div>

                @if($block->gender_type)
                <div class="card mt-3">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Gender Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-{{ $block->gender_type == 'male' ? 'info' : ($block->gender_type == 'female' ? 'success' : 'secondary') }}">
                            <i class="align-middle me-2" data-feather="users"></i>
                            <strong>
                                @if($block->gender_type == 'male')
                                    This block is restricted to male students only.
                                @elseif($block->gender_type == 'female')
                                    This block is restricted to female students only.
                                @else
                                    This block accepts students of all genders.
                                @endif
                            </strong>
                        </div>
                        
                        @if($block->gender_type != 'mixed')
                            <p class="text-muted small mb-0">
                                <i class="align-middle me-1" data-feather="info"></i>
                                Students of other genders will not see this block when searching for rooms.
                            </p>
                        @endif
                    </div>
                </div>
                @endif
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Rooms in this Block</h5>
                <span class="badge bg-info">{{ $block->rooms->count() }} Total</span>
            </div>
            <div class="card-body">
                @if($block->rooms->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Room</th>
                                    <th>Floor</th>
                                    <th>Capacity</th>
                                    <th>Occupied</th>
                                    <th>Available</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($block->rooms->sortBy('room_number') as $room)
                                <tr>
                                    <td><strong>{{ $room->room_number }}</strong></td>
                                    <td>{{ $room->floor ?? 'N/A' }}</td>
                                    <td>{{ $room->capacity }}</td>
                                    <td>{{ $room->current_occupants }}</td>
                                    <td>
                                        <span class="badge {{ $room->beds_left > 0 ? 'bg-success' : 'bg-danger' }}">
                                            {{ $room->beds_left }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($room->beds_left == 0)
                                            <span class="badge bg-danger">Full</span>
                                        @elseif($room->beds_left < $room->capacity / 2)
                                            <span class="badge bg-warning">Limited</span>
                                        @else
                                            <span class="badge bg-success">Available</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('admin.rooms.show', $room->id) }}" class="btn btn-info" title="View">
                                                <i class="align-middle" data-feather="eye"></i>
                                            </a>
                                            <a href="{{ route('admin.rooms.edit', $room->id) }}" class="btn btn-primary" title="Edit">
                                                <i class="align-middle" data-feather="edit-2"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="align-middle mb-3" data-feather="home" style="width: 64px; height: 64px; color: #ccc;"></i>
                        <h5>No Rooms Found</h5>
                        <p class="text-muted">This block doesn't have any rooms yet.</p>
                        <a href="{{ route('admin.rooms.create', ['block_id' => $block->id]) }}" class="btn btn-primary">
                            <i class="align-middle me-2" data-feather="plus"></i> Add Your First Room
                        </a>
                    </div>
                @endif
            </div>
        </div>

        @if($block->rooms->count() > 0)
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0">Occupancy Overview by Floor</h5>
            </div>
            <div class="card-body">
                @php
                    $roomsByFloor = $block->rooms->groupBy('floor');
                @endphp
                
                @foreach($roomsByFloor as $floor => $floorRooms)
                    @php
                        $floorCapacity = $floorRooms->sum('capacity');
                        $floorOccupants = $floorRooms->sum('current_occupants');
                        $floorPercentage = $floorCapacity > 0 ? round(($floorOccupants / $floorCapacity) * 100, 2) : 0;
                        $progressClass = $floorPercentage > 80 ? 'bg-danger' : ($floorPercentage > 50 ? 'bg-warning' : 'bg-success');
                    @endphp
                    
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <strong>{{ $floor ?: 'Ground Floor' }}</strong>
                            <span class="text-muted">
                                {{ $floorOccupants }}/{{ $floorCapacity }} beds occupied
                            </span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar {{ $progressClass }}" 
                                 role="progressbar" 
                                 style="width: {{ $floorPercentage }}%;" 
                                 aria-valuenow="{{ $floorPercentage }}" 
                                 aria-valuemin="0" 
                                 aria-valuemax="100">
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>

{{-- Status Update Modal --}}
<div class="modal fade" id="statusModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="statusForm" method="POST">
                @csrf
                @method('PATCH')
                <div class="modal-header">
                    <h5 class="modal-title">Update Block Status</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                            <option value="maintenance">Maintenance</option>
                        </select>
                    </div>
                    <div class="alert alert-info small">
                        <i class="align-middle me-1" data-feather="info"></i>
                        Changing status affects room visibility to students.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Status</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Generate Rooms Modal --}}
<div class="modal fade" id="generateRoomsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="generateRoomsForm" method="POST" action="{{ route('admin.blocks.generate-rooms', $block->id) }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Generate Missing Rooms for {{ $block->name }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @php
                        $missingRooms = $block->missing_rooms;
                    @endphp
                    
                    @if(count($missingRooms) > 0)
                        <p>The following rooms are expected based on block configuration but don't exist yet:</p>
                        <div class="row">
                            @foreach($missingRooms as $room)
                                <div class="col-md-3 mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="room_numbers[]" value="{{ $room }}" id="room_{{ $loop->index }}" checked>
                                        <label class="form-check-label" for="room_{{ $loop->index }}">
                                            {{ $room }}
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        <div class="mt-3">
                            <label class="form-label">Default Capacity for New Rooms</label>
                            <select name="default_capacity" class="form-select">
                                <option value="2">2 Persons</option>
                                <option value="3">3 Persons</option>
                                <option value="4" selected>4 Persons</option>
                                <option value="5">5 Persons</option>
                                <option value="6">6 Persons</option>
                                <option value="8">8 Persons</option>
                            </select>
                            <small class="text-muted">This will be applied to all selected rooms</small>
                        </div>
                    @else
                        <div class="alert alert-success">
                            <i class="align-middle me-2" data-feather="check-circle"></i>
                            All expected rooms are already created!
                        </div>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    @if(count($missingRooms) > 0)
                        <button type="submit" class="btn btn-primary">Generate Selected Rooms</button>
                    @endif
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function updateStatus(blockId, currentStatus) {
        const modal = new bootstrap.Modal(document.getElementById('statusModal'));
        const form = document.getElementById('statusForm');
        form.action = `/admin/blocks/${blockId}/status`;
        form.querySelector('select[name="status"]').value = currentStatus;
        modal.show();
    }
    
    function generateRooms(blockId) {
        const modal = new bootstrap.Modal(document.getElementById('generateRoomsModal'));
        modal.show();
    }
    
    // Handle select all/none for room generation
    document.addEventListener('DOMContentLoaded', function() {
        const selectAllBtn = document.createElement('button');
        selectAllBtn.type = 'button';
        selectAllBtn.className = 'btn btn-sm btn-outline-secondary mt-2';
        selectAllBtn.innerHTML = 'Select All';
        
        const modalBody = document.querySelector('#generateRoomsModal .modal-body');
        if (modalBody) {
            const checkboxes = modalBody.querySelectorAll('input[type="checkbox"]');
            if (checkboxes.length > 0) {
                const buttonContainer = document.createElement('div');
                buttonContainer.className = 'mt-2';
                buttonContainer.appendChild(selectAllBtn);
                modalBody.appendChild(buttonContainer);
                
                let allSelected = true;
                selectAllBtn.addEventListener('click', function() {
                    allSelected = !allSelected;
                    checkboxes.forEach(cb => cb.checked = allSelected);
                    selectAllBtn.innerHTML = allSelected ? 'Select None' : 'Select All';
                });
            }
        }
    });
</script>
@endpush