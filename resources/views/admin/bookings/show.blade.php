@extends('layouts.app')

@section('title', 'Booking Details - Hostel Management System')

@section('content')
<div class="mb-3">
    <h1 class="h3 d-inline align-middle">Booking Details #{{ $booking->id }}</h1>
    <a href="{{ route('admin.bookings.index') }}" class="btn btn-secondary float-end">
        <i class="align-middle" data-feather="arrow-left"></i> Back to Bookings
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible" role="alert">
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        <div class="alert-message">
            {{ session('success') }}
        </div>
    </div>
@endif

<div class="row">
    <div class="col-12 col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Booking Information</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th>Booking ID:</th>
                        <td><strong>#{{ $booking->id }}</strong></td>
                    </tr>
                    <tr>
                        <th>Status:</th>
                        <td>
                            @if($booking->status == 'confirmed')
                                <span class="badge bg-success">Confirmed</span>
                            @elseif($booking->status == 'pending')
                                <span class="badge bg-warning">Pending</span>
                            @elseif($booking->status == 'cancelled')
                                <span class="badge bg-danger">Cancelled</span>
                            @else
                                <span class="badge bg-secondary">{{ ucfirst($booking->status) }}</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Booking Date:</th>
                        <td>{{ $booking->created_at->format('d M Y, h:i A') }}</td>
                    </tr>
                    <tr>
                        <th>Check-in Date:</th>
                        <td>{{ $booking->check_in_date ? $booking->check_in_date->format('d M Y') : 'Not set' }}</td>
                    </tr>
                    <tr>
                        <th>Check-out Date:</th>
                        <td>{{ $booking->check_out_date ? $booking->check_out_date->format('d M Y') : 'Not set' }}</td>
                    </tr>
                    <tr>
                        <th>Notes:</th>
                        <td>{{ $booking->notes ?? 'No notes' }}</td>
                    </tr>
                </table>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0">Update Status</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.bookings.status', $booking->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="row">
                        <div class="col-md-8">
                            <select name="status" class="form-select" {{ $booking->status == 'cancelled' || $booking->status == 'completed' ? 'disabled' : '' }}>
                                <option value="pending" {{ $booking->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="confirmed" {{ $booking->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                <option value="cancelled" {{ $booking->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                <option value="completed" {{ $booking->status == 'completed' ? 'selected' : '' }}>Completed</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary w-100" {{ $booking->status == 'cancelled' || $booking->status == 'completed' ? 'disabled' : '' }}>
                                Update
                            </button>
                        </div>
                    </div>
                </form>
                
                @if($booking->status == 'cancelled' || $booking->status == 'completed')
                    <div class="alert alert-info mt-3 mb-0">
                        <i class="align-middle me-2" data-feather="info"></i>
                        This booking is {{ $booking->status }} and cannot be modified.
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-12 col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Student Information</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th>Name:</th>
                        <td>{{ $booking->user->name }}</td>
                    </tr>
                    <tr>
                        <th>Email:</th>
                        <td>{{ $booking->user->email }}</td>
                    </tr>
                    <tr>
                        <th>Registration No:</th>
                        <td>{{ $booking->user->registration_number }}</td>
                    </tr>
                    <tr>
                        <th>Phone:</th>
                        <td>{{ $booking->user->phone ?? 'Not provided' }}</td>
                    </tr>
                </table>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0">Room Information</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th>Room Number:</th>
                        <td><strong>{{ $booking->room->room_number }}</strong></td>
                    </tr>
                    <tr>
                        <th>Capacity:</th>
                        <td>{{ $booking->room->capacity }} persons</td>
                    </tr>
                    <tr>
                        <th>Current Occupants:</th>
                        <td>{{ $booking->room->current_occupants }}</td>
                    </tr>
                    <tr>
                        <th>Beds Left:</th>
                        <td>
                            <span class="badge {{ $booking->room->beds_left > 0 ? 'bg-success' : 'bg-danger' }}">
                                {{ $booking->room->beds_left }}
                            </span>
                        </td>
                    </tr>
                </table>
                
                <a href="{{ route('admin.rooms.show', $booking->room->id) }}" class="btn btn-sm btn-primary">
                    <i class="align-middle me-1" data-feather="eye"></i> View Room Details
                </a>
            </div>
        </div>
    </div>
</div>
@endsection