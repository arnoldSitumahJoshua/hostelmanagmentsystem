@extends('layouts.app')

@section('title', 'Student Dashboard - Hostel Management System')

@section('content')
<div class="mb-3">
    <h1 class="h3 d-inline align-middle">Student Dashboard</h1>
    <span class="badge bg-success ms-2">Welcome, {{ auth()->user()->name }}</span>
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

@if($hasActiveBooking ?? false)
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'info',
                title: 'Active Booking Found',
                html: 'You already have an active booking for <strong>Room {{ $activeBooking->room->room_number ?? 'N/A' }}</strong>.<br><br>You cannot book another room until this booking is cancelled or completed.',
                showConfirmButton: true,
                confirmButtonText: 'View My Booking',
                showCancelButton: true,
                cancelButtonText: 'OK',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '{{ route('student.bookings') }}';
                }
            });
        });
    </script>
@endif

<div class="row">
    <div class="col-xl-6 col-xxl-5 d-flex">
        <div class="w-100">
            <div class="row">
                <div class="col-sm-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col mt-0">
                                    <h5 class="card-title">Available Rooms</h5>
                                </div>
                                <div class="col-auto">
                                    <div class="stat text-primary">
                                        <i class="align-middle" data-feather="home"></i>
                                    </div>
                                </div>
                            </div>
                            <h1 class="mt-1 mb-3">{{ $availableRoomsCount }}</h1>
                            <div class="mb-0">
                                <span class="text-success">Ready for booking</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col mt-0">
                                    <h5 class="card-title">My Bookings</h5>
                                </div>
                                <div class="col-auto">
                                    <div class="stat text-primary">
                                        <i class="align-middle" data-feather="book"></i>
                                    </div>
                                </div>
                            </div>
                            <h1 class="mt-1 mb-3">{{ $myBookingsCount }}</h1>
                            <div class="mb-0">
                                @if($hasActiveBooking ?? false)
                                    <span class="text-warning">
                                        <i class="align-middle" data-feather="alert-circle"></i>
                                        You have 1 active booking
                                    </span>
                                @else
                                    <span class="text-muted">No active bookings</span>
                                @endif
                                <br>
                                <a href="{{ route('student.bookings') }}" class="text-muted small">View all bookings</a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-sm-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col mt-0">
                                    <h5 class="card-title">Beds Remaining</h5>
                                </div>
                                <div class="col-auto">
                                    <div class="stat text-primary">
                                        <i class="align-middle" data-feather="minus-circle"></i>
                                    </div>
                                </div>
                            </div>
                            <h1 class="mt-1 mb-3">{{ $totalBedsRemaining }}</h1>
                            <div class="mb-0">
                                <span class="text-muted">Across all rooms</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col mt-0">
                                    <h5 class="card-title">Total Rooms</h5>
                                </div>
                                <div class="col-auto">
                                    <div class="stat text-primary">
                                        <i class="align-middle" data-feather="grid"></i>
                                    </div>
                                </div>
                            </div>
                            <h1 class="mt-1 mb-3">{{ $totalRooms }}</h1>
                            <div class="mb-0">
                                <a href="{{ route('student.rooms.available') }}" class="text-muted">View available rooms</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-6 col-xxl-7">
        <div class="card flex-fill w-100">
            <div class="card-header">
                <h5 class="card-title mb-0">Recent Bookings</h5>
            </div>
            <div class="card-body py-3">
                <div class="chart chart-sm">
                    <canvas id="chartjs-dashboard-line"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12 col-md-12 col-xxl-12 d-flex">
        <div class="card flex-fill w-100">
            <div class="card-header">
                <h5 class="card-title mb-0">Available Rooms</h5>
            </div>
            <table class="table table-hover my-0">
                <thead>
                    <tr>
                        <th>Room</th>
                        <th class="d-none d-xl-table-cell">Capacity</th>
                        <th class="d-none d-xl-table-cell">Beds Left</th>
                        <th>Status</th>
                        <th class="d-none d-md-table-cell">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($availableRooms as $room)
                    <tr>
                        <td>{{ $room->room_number }}</td>
                        <td class="d-none d-xl-table-cell">{{ $room->capacity }}</td>
                        <td class="d-none d-xl-table-cell">{{ $room->beds_left }}</td>
                        <td>
                            <span class="badge {{ $room->beds_left > 0 ? 'bg-success' : 'bg-danger' }}">
                                {{ $room->beds_left > 0 ? 'Available' : 'Full' }}
                            </span>
                        </td>
                        <td class="d-none d-md-table-cell">
                            @if($room->beds_left > 0)
                                @if($hasActiveBooking ?? false)
                                    <button class="btn btn-sm btn-secondary" 
                                            onclick="showActiveBookingAlert('{{ $activeBooking->room->room_number ?? 'N/A' }}')"
                                            title="You already have an active booking">
                                        <i class="align-middle" data-feather="alert-circle"></i> Cannot Book
                                    </button>
                                @else
                                    {{-- Updated form with event passing --}}
                                    <form action="{{ route('student.rooms.book', $room->id) }}" method="POST" style="display: inline;" 
                                          onsubmit="return confirmBooking.call(this, event, '{{ $room->room_number }}')">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-primary">
                                            <i class="align-middle" data-feather="check-circle"></i> Book
                                        </button>
                                    </form>
                                @endif
                            @else
                                <button class="btn btn-sm btn-secondary" disabled>
                                    <i class="align-middle" data-feather="x-circle"></i> Full
                                </button>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">No rooms available</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Line chart for bookings over time
        var ctx = document.getElementById("chartjs-dashboard-line").getContext("2d");
        var gradient = ctx.createLinearGradient(0, 0, 0, 225);
        gradient.addColorStop(0, "rgba(215, 227, 244, 1)");
        gradient.addColorStop(1, "rgba(215, 227, 244, 0)");
        
        new Chart(document.getElementById("chartjs-dashboard-line"), {
            type: "line",
            data: {
                labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
                datasets: [{
                    label: "Bookings",
                    fill: true,
                    backgroundColor: gradient,
                    borderColor: window.theme.primary,
                    data: {!! json_encode($monthlyBookings ?? [0,0,0,0,0,0,0,0,0,0,0,0]) !!}
                }]
            },
            options: {
                maintainAspectRatio: false,
                legend: {
                    display: false
                },
                tooltips: {
                    intersect: false
                },
                hover: {
                    intersect: true
                },
                plugins: {
                    filler: {
                        propagate: false
                    }
                },
                scales: {
                    xAxes: [{
                        reverse: true,
                        gridLines: {
                            color: "rgba(0,0,0,0.0)"
                        }
                    }],
                    yAxes: [{
                        ticks: {
                            stepSize: 1
                        },
                        display: true,
                        borderDash: [3, 3],
                        gridLines: {
                            color: "rgba(0,0,0,0.0)"
                        }
                    }]
                }
            }
        });
    });
    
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
    
    // Updated function to confirm booking with proper event handling
    function confirmBooking(event, roomNumber) {
        // Prevent default form submission
        event.preventDefault();
        
        // Store reference to the form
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
                // Submit the form programmatically
                form.submit();
            }
        });
        
        return false; // Prevent default form submission
    }
</script>
@endpush