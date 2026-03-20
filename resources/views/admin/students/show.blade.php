@extends('layouts.app')

@section('title', 'Student Details - Hostel Management System')

@section('content')
<div class="mb-3">
    <h1 class="h3 d-inline align-middle">Student Details: {{ $student->name }}</h1>
    <a href="{{ route('admin.students.index') }}" class="btn btn-secondary float-end">
        <i class="align-middle" data-feather="arrow-left"></i> Back to Students
    </a>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Profile Photo</h5>
            </div>
            <div class="card-body text-center">
                @if($student->avatar)
                    <img src="{{ asset('storage/' . $student->avatar) }}" 
                         alt="{{ $student->name }}" 
                         class="rounded-circle img-fluid mb-3" 
                         style="width: 150px; height: 150px; object-fit: cover;">
                @else
                    <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 150px; height: 150px;">
                        <i class="align-middle" data-feather="user" style="width: 64px; height: 64px;"></i>
                    </div>
                @endif
                
                @if($student->avatar)
                    <div class="mt-2">
                        <a href="{{ asset('storage/' . $student->avatar) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                            <i class="align-middle me-1" data-feather="external-link"></i> View Full Size
                        </a>
                    </div>
                @endif
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0">Student Information</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th>Name:</th>
                        <td><strong>{{ $student->name }}</strong></td>
                    </tr>
                    <tr>
                        <th>Registration No:</th>
                        <td>{{ $student->registration_number }}</td>
                    </tr>
                    <tr>
                        <th>Email:</th>
                        <td>{{ $student->email }}</td>
                    </tr>
                    <tr>
                        <th>Phone:</th>
                        <td>{{ $student->phone ?? 'Not provided' }}</td>
                    </tr>
                    <tr>
                        <th>Address:</th>
                        <td>{{ $student->address ?? 'Not provided' }}</td>
                    </tr>
                    <tr>
                        <th>Joined:</th>
                        <td>{{ $student->created_at->format('d M Y') }}</td>
                    </tr>
                </table>
                
                <div class="mt-3">
                    <a href="{{ route('admin.students.edit', $student->id) }}" class="btn btn-primary">
                        <i class="align-middle me-2" data-feather="edit-2"></i> Edit Student
                    </a>
                </div>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0">Statistics</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th>Total Bookings:</th>
                        <td><span class="badge bg-info">{{ $stats['total_bookings'] }}</span></td>
                    </tr>
                    <tr>
                        <th>Active Bookings:</th>
                        <td><span class="badge bg-success">{{ $stats['active_bookings'] }}</span></td>
                    </tr>
                    <tr>
                        <th>Cancelled:</th>
                        <td><span class="badge bg-danger">{{ $stats['cancelled_bookings'] }}</span></td>
                    </tr>
                    <tr>
                        <th>Completed:</th>
                        <td><span class="badge bg-secondary">{{ $stats['completed_bookings'] }}</span></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Booking History</h5>
            </div>
            <div class="card-body">
                @if($student->bookings->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Room</th>
                                    <th>Booking Date</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($student->bookings as $booking)
                                <tr>
                                    <td>{{ $booking->room->room_number }}</td>
                                    <td>{{ $booking->created_at->format('d M Y, h:i A') }}</td>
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
                                        <a href="{{ route('admin.bookings.show', $booking->id) }}" class="btn btn-sm btn-primary">
                                            <i class="align-middle" data-feather="eye"></i> View
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center py-4 mb-0">No bookings found for this student.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection