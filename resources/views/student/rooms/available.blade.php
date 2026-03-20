@extends('layouts.app')

@section('title', 'Available Rooms - Hostel Management System')

@section('content')
<div class="mb-3">
    <h1 class="h3 d-inline align-middle">Available Rooms</h1>
    <span class="badge bg-info ms-2">{{ $availableRooms->total() }} rooms available</span>
</div>

@if(session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: '{{ session('success') }}',
                timer: 3000,
                showConfirmButton: false
            });
        });
    </script>
@endif

@if(session('error'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: '{{ session('error') }}',
                timer: 3000,
                showConfirmButton: false
            });
        });
    </script>
@endif

@if(isset($hasActiveBooking) && $hasActiveBooking)
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'info',
                title: 'Active Booking Found',
                html: 'You already have an active booking for <strong>Room {{ $activeBooking->room->room_number ?? 'N/A' }}</strong>.<br><br>You cannot book another room until this booking is cancelled or completed.',
                showConfirmButton: true,
                confirmButtonText: 'View My Booking',
                showCancelButton: true,
                cancelButtonText: 'Continue Browsing',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '{{ route('student.bookings') }}';
                }
            });
        });
    </script>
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
                <form method="GET" action="{{ route('student.rooms.available') }}" class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Block</label>
                        <select name="block" class="form-select" onchange="this.form.submit()">
                            <option value="all">All Blocks</option>
                            @foreach($blocks as $block)
                                <option value="{{ $block->id }}" {{ request('block', 'all') == $block->id ? 'selected' : '' }}>
                                    {{ $block->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Floor</label>
                        <select name="floor" class="form-select" onchange="this.form.submit()">
                            <option value="all">All Floors</option>
                            @foreach($floors as $floor)
                                <option value="{{ $floor }}" {{ request('floor', 'all') == $floor ? 'selected' : '' }}>
                                    {{ $floor }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Capacity</label>
                        <select name="capacity" class="form-select" onchange="this.form.submit()">
                            <option value="all">Any Capacity</option>
                            <option value="2" {{ request('capacity') == '2' ? 'selected' : '' }}>2 Persons</option>
                            <option value="3" {{ request('capacity') == '3' ? 'selected' : '' }}>3 Persons</option>
                            <option value="4" {{ request('capacity') == '4' ? 'selected' : '' }}>4 Persons</option>
                            <option value="5" {{ request('capacity') == '5' ? 'selected' : '' }}>5 Persons</option>
                            <option value="6" {{ request('capacity') == '6' ? 'selected' : '' }}>6 Persons</option>
                            <option value="8" {{ request('capacity') == '8' ? 'selected' : '' }}>8 Persons</option>
                        </select>
                    </div>
                    
                    <div class="col-md-3 d-flex align-items-end">
                        <a href="{{ route('student.rooms.available') }}" class="btn btn-outline-secondary w-100">
                            <i class="align-middle me-2" data-feather="x-circle"></i> Clear Filters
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
                <h5 class="card-title mb-0">Rooms Available for Booking</h5>
                <h6 class="card-subtitle text-muted">Rooms that are not full are displayed below</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Room</th>
                                <th>Block</th>
                                <th>Gender</th>
                                <th>Floor</th>
                                <th>Capacity</th>
                                <th>Beds Left</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($availableRooms as $room)
                            <tr>
                                <td><strong>{{ $room->room_number }}</strong></td>
                                <td>
                                    @if($room->block)
                                        <span class="fw-bold">{{ $room->block->name }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($room->block)
                                        @if($room->block->gender_type == 'male')
                                            <span class="badge bg-info">Male Only</span>
                                        @elseif($room->block->gender_type == 'female')
                                            <span class="badge bg-success">Female Only</span>
                                        @else
                                            <span class="badge bg-secondary">Mixed</span>
                                        @endif
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>{{ $room->floor ?? '-' }}</td>
                                <td>{{ $room->capacity }} Persons</td>
                                <td>
                                    <span class="badge {{ $room->beds_left > 2 ? 'bg-success' : ($room->beds_left > 0 ? 'bg-warning' : 'bg-danger') }}">
                                        {{ $room->beds_left }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge {{ $room->beds_left > 0 ? 'bg-success' : 'bg-danger' }}">
                                        {{ $room->beds_left > 0 ? 'Available' : 'Full' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        {{-- View Details Button --}}
                                        <a href="{{ route('student.rooms.show', $room->id) }}" 
                                           class="btn btn-info" 
                                           title="View Room Details">
                                            <i class="align-middle" data-feather="eye"></i>
                                        </a>
                                        
                                        {{-- Book Button --}}
                                        @if($room->beds_left > 0)
                                            @if(isset($hasActiveBooking) && $hasActiveBooking)
                                                <button class="btn btn-secondary" 
                                                        onclick="showActiveBookingAlert('{{ $activeBooking->room->room_number ?? 'N/A' }}')"
                                                        title="You already have an active booking">
                                                    <i class="align-middle" data-feather="alert-circle"></i>
                                                </button>
                                            @else
                                                <form action="{{ route('student.rooms.book', $room->id) }}" method="POST" style="display: inline;" 
                                                      onsubmit="return confirmBooking.call(this, event, '{{ $room->room_number }}')">
                                                    @csrf
                                                    <button type="submit" class="btn btn-success" title="Book Now">
                                                        <i class="align-middle" data-feather="check-circle"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        @else
                                            <button class="btn btn-secondary" disabled title="Room Full">
                                                <i class="align-middle" data-feather="x-circle"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <i class="align-middle mb-2" data-feather="home" style="width: 48px; height: 48px;"></i>
                                    <p class="mb-0">No rooms available matching your criteria</p>
                                    <p class="text-muted">Try adjusting your filters or check back later</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-3">
                    {{ $availableRooms->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Function to show active booking alert
    function showActiveBookingAlert(roomNumber) {
        Swal.fire({
            icon: 'warning',
            title: 'Active Booking Detected',
            html: 'You already have an active booking for <strong>Room ' + roomNumber + '</strong>.<br><br>You cannot book another room until this booking is cancelled or completed.',
            showConfirmButton: true,
            confirmButtonText: 'View My Booking',
            showCancelButton: true,
            cancelButtonText: 'Close',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '{{ route('student.bookings') }}';
            }
        });
    }
    
    // Function to confirm booking
    function confirmBooking(event, roomNumber) {
        event.preventDefault();
        var form = this;
        
        Swal.fire({
            icon: 'question',
            title: 'Confirm Booking',
            html: 'Are you sure you want to book <strong>Room ' + roomNumber + '</strong>?',
            showConfirmButton: true,
            confirmButtonText: 'Yes, Book It!',
            confirmButtonColor: '#28a745',
            showCancelButton: true,
            cancelButtonText: 'Cancel',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
        
        return false;
    }
</script>
@endpush