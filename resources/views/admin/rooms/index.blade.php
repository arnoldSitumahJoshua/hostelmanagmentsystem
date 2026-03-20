@extends('layouts.app')

@section('title', 'Room Management - Hostel Management System')

@section('content')
<div class="mb-3">
    <h1 class="h3 d-inline align-middle">Room Management</h1>
    <a href="{{ route('admin.rooms.create') }}" class="btn btn-primary float-end">
        <i class="align-middle" data-feather="plus"></i> Add New Room
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible" role="alert">
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        <div class="alert-message">
            <i class="align-middle me-2" data-feather="check-circle"></i>
            {{ session('success') }}
        </div>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible" role="alert">
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        <div class="alert-message">
            <i class="align-middle me-2" data-feather="alert-circle"></i>
            {{ session('error') }}
        </div>
    </div>
@endif

{{-- Filter Section --}}
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="align-middle me-2" data-feather="filter"></i>
                    Filter Rooms
                </h5>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('admin.rooms.index') }}" class="row g-3">
                    <div class="col-md-2">
                        <label class="form-label">Search</label>
                        <input type="text" name="search" class="form-control" placeholder="Room #, Block, Floor" value="{{ request('search') }}">
                    </div>
                    
                    <div class="col-md-2">
                        <label class="form-label">Block</label>
                        <select name="block" class="form-select">
                            <option value="">All Blocks</option>
                            @foreach($blocks as $block)
                                <option value="{{ $block->code }}" {{ request('block') == $block->code ? 'selected' : '' }}>
                                    {{ $block->name }} ({{ $block->code }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="col-md-2">
                        <label class="form-label">Floor</label>
                        <select name="floor" class="form-select">
                            <option value="">All Floors</option>
                            @foreach($floors as $floor)
                                <option value="{{ $floor }}" {{ request('floor') == $floor ? 'selected' : '' }}>
                                    {{ $floor }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="col-md-2">
                        <label class="form-label">Capacity</label>
                        <select name="capacity" class="form-select">
                            <option value="">Any</option>
                            <option value="2" {{ request('capacity') == '2' ? 'selected' : '' }}>2 Persons</option>
                            <option value="3" {{ request('capacity') == '3' ? 'selected' : '' }}>3 Persons</option>
                            <option value="4" {{ request('capacity') == '4' ? 'selected' : '' }}>4 Persons</option>
                            <option value="5" {{ request('capacity') == '5' ? 'selected' : '' }}>5 Persons</option>
                            <option value="6" {{ request('capacity') == '6' ? 'selected' : '' }}>6 Persons</option>
                            <option value="8" {{ request('capacity') == '8' ? 'selected' : '' }}>8 Persons</option>
                        </select>
                    </div>
                    
                    <div class="col-md-2">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">All</option>
                            <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>Available</option>
                            <option value="limited" {{ request('status') == 'limited' ? 'selected' : '' }}>Limited</option>
                            <option value="full" {{ request('status') == 'full' ? 'selected' : '' }}>Full</option>
                        </select>
                    </div>
                    
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="align-middle me-2" data-feather="filter"></i> Apply
                        </button>
                        <a href="{{ route('admin.rooms.index') }}" class="btn btn-secondary">
                            <i class="align-middle me-2" data-feather="x-circle"></i> Clear
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">All Rooms</h5>
                <h6 class="card-subtitle text-muted">Manage room capacity, furniture and status</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Room</th>
                                <th>Block</th>
                                <th>Floor</th>
                                <th>Capacity</th>
                                <th>Occupied</th>
                                <th>Beds Left</th>
                                <th>Furniture</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($rooms as $room)
                            <tr>
                                <td><strong>{{ $room->room_number }}</strong></td>
                                <td>
                                    @if($room->block)
                                        <span class="badge bg-info">{{ $room->block->name }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>{{ $room->floor ?? '-' }}</td>
                                <td>{{ $room->capacity }}</td>
                                <td>{{ $room->current_occupants }}</td>
                                <td>
                                    <span class="badge {{ $room->beds_left > 0 ? 'bg-success' : 'bg-danger' }}">
                                        {{ $room->beds_left }}
                                    </span>
                                </td>
                                <td>
                                    @if($room->track_furniture)
                                        <span class="badge bg-success" title="Chairs: {{ $room->number_of_chairs }}, Desks: {{ $room->number_of_desks }}, Keys: {{ $room->number_of_keys }}">
                                            <i class="align-middle" data-feather="package"></i> {{ $room->number_of_chairs + $room->number_of_desks + $room->number_of_keys }}
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            <i class="align-middle" data-feather="x"></i> Disabled
                                        </span>
                                    @endif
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
                                        <form action="{{ route('admin.rooms.destroy', $room->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this room?')">
                                                <i class="align-middle" data-feather="trash-2"></i>
                                            </button>
                                        </form>
                                        <a href="{{ route('admin.rooms.duplicate', $room->id) }}" class="btn btn-secondary" title="Duplicate">
                                            <i class="align-middle" data-feather="copy"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="text-center py-4">
                                    <i class="align-middle mb-2" data-feather="grid" style="width: 48px; height: 48px;"></i>
                                    <p class="mb-0">No rooms found matching your criteria</p>
                                    <p class="text-muted">Try adjusting your filters</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-3">
                    {{ $rooms->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection