@extends('layouts.app')

@section('title', 'Room Details - Hostel Management System')

@section('content')
<div class="mb-3">
    <h1 class="h3 d-inline align-middle">Room Details: {{ $room->room_number }}</h1>
    <a href="{{ route('admin.rooms.index') }}" class="btn btn-secondary float-end">
        <i class="align-middle" data-feather="arrow-left"></i> Back to Rooms
    </a>
</div>

<div class="row">
    <div class="col-12 col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Room Information</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th>Room Number:</th>
                        <td><strong>{{ $room->room_number }}</strong></td>
                    </tr>
                    <tr>
                        <th>Capacity:</th>
                        <td>{{ $room->capacity }} persons</td>
                    </tr>
                    <tr>
                        <th>Current Occupants:</th>
                        <td>{{ $room->current_occupants }}</td>
                    </tr>
                    <tr>
                        <th>Beds Left:</th>
                        <td>
                            <span class="badge {{ $room->beds_left > 0 ? 'bg-success' : 'bg-danger' }}" style="font-size: 1rem;">
                                {{ $room->beds_left }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Floor:</th>
                        <td>{{ $room->floor ?? 'Not specified' }}</td>
                    </tr>
                    <tr>
                        <th>Building:</th>
                        <td>{{ $room->building ?? 'Not specified' }}</td>
                    </tr>
                    <tr>
                        <th>Status:</th>
                        <td>
                            @if($room->beds_left == 0)
                                <span class="badge bg-danger">Full</span>
                            @elseif($room->beds_left < $room->capacity / 2)
                                <span class="badge bg-warning">Limited Availability</span>
                            @else
                                <span class="badge bg-success">Available</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Active:</th>
                        <td>
                            @if($room->is_active)
                                <span class="badge bg-success">Yes</span>
                            @else
                                <span class="badge bg-danger">No</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Created:</th>
                        <td>{{ $room->created_at->format('d M Y, h:i A') }}</td>
                    </tr>
                    <tr>
                        <th>Last Updated:</th>
                        <td>{{ $room->updated_at->format('d M Y, h:i A') }}</td>
                    </tr>
                </table>
                
                <div class="mt-3">
                    <a href="{{ route('admin.rooms.edit', $room->id) }}" class="btn btn-primary">
                        <i class="align-middle me-2" data-feather="edit-2"></i> Edit Room
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Room Description</h5>
            </div>
            <div class="card-body">
                <p>{{ $room->description ?? 'No description available for this room.' }}</p>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0">Current Bookings</h5>
            </div>
            <div class="card-body">
                @if($room->bookings->count() > 0)
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Status</th>
                                <th>Booked On</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($room->bookings as $booking)
                            <tr>
                                <td>{{ $booking->user->name }}</td>
                                <td>
                                    <span class="badge bg-{{ $booking->status == 'confirmed' ? 'success' : ($booking->status == 'pending' ? 'warning' : 'secondary') }}">
                                        {{ ucfirst($booking->status) }}
                                    </span>
                                </td>
                                <td>{{ $booking->created_at->format('d M Y') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="text-muted mb-0">No bookings for this room yet.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection