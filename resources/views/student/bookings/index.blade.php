@extends('layouts.app')

@section('title', 'My Bookings - Hostel Management System')

@section('content')
<div class="mb-3">
    <h1 class="h3 d-inline align-middle">My Bookings</h1>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">All Your Bookings</h5>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible" role="alert">
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        <div class="alert-message">
                            {{ session('success') }}
                        </div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        <div class="alert-message">
                            {{ session('error') }}
                        </div>
                    </div>
                @endif

                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Room</th>
                            <th>Booking Date</th>
                            <th>Check In</th>
                            <th>Check Out</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bookings as $booking)
                        <tr>
                            <td><strong>{{ $booking->room->room_number }}</strong></td>
                            <td>{{ $booking->created_at->format('d M Y, h:i A') }}</td>
                            <td>{{ $booking->check_in_date ? $booking->check_in_date->format('d M Y') : 'Not set' }}</td>
                            <td>{{ $booking->check_out_date ? $booking->check_out_date->format('d M Y') : 'Not set' }}</td>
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
                            <td>
                                <a href="{{ route('student.booking.confirmation', $booking->id) }}" class="btn btn-sm btn-info">
                                    <i class="align-middle" data-feather="eye"></i> View
                                </a>
                                
                                @if(in_array($booking->status, ['pending', 'confirmed']))
                                    <form action="{{ route('student.booking.cancel', $booking->id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-danger" 
                                                onclick="return confirm('Are you sure you want to cancel this booking?')">
                                            <i class="align-middle" data-feather="x-circle"></i> Cancel
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <i class="align-middle mb-2" data-feather="book" style="width: 48px; height: 48px;"></i>
                                <p class="mb-0">You have no bookings yet</p>
                                <p class="text-muted">Visit the Available Rooms page to book a room</p>
                                <a href="{{ route('student.rooms.available') }}" class="btn btn-primary mt-2">
                                    View Available Rooms
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                
                <div class="mt-3">
                    {{ $bookings->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection