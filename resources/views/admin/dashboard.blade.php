@extends('layouts.app')

@section('title', 'Admin Dashboard - Hostel Management System')

@section('content')
<div class="mb-3">
    <h1 class="h3 d-inline align-middle">Admin Dashboard</h1>
    <span class="badge bg-danger ms-2">Admin Panel</span>
</div>

<div class="row">
    <div class="col-12 col-sm-6 col-xl-3">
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
                    <span class="text-success"><i class="mdi mdi-arrow-bottom-right"></i> Total rooms in system</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col mt-0">
                        <h5 class="card-title">Total Students</h5>
                    </div>
                    <div class="col-auto">
                        <div class="stat text-primary">
                            <i class="align-middle" data-feather="users"></i>
                        </div>
                    </div>
                </div>
                <h1 class="mt-1 mb-3">{{ $totalStudents }}</h1>
                <div class="mb-0">
                    <span class="text-success">Registered students</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col mt-0">
                        <h5 class="card-title">Total Bookings</h5>
                    </div>
                    <div class="col-auto">
                        <div class="stat text-primary">
                            <i class="align-middle" data-feather="book"></i>
                        </div>
                    </div>
                </div>
                <h1 class="mt-1 mb-3">{{ $totalBookings }}</h1>
                <div class="mb-0">
                    <span class="text-success">All time bookings</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col mt-0">
                        <h5 class="card-title">Full Rooms</h5>
                    </div>
                    <div class="col-auto">
                        <div class="stat text-primary">
                            <i class="align-middle" data-feather="alert-circle"></i>
                        </div>
                    </div>
                </div>
                <h1 class="mt-1 mb-3">{{ $fullRooms }}</h1>
                <div class="mb-0">
                    <span class="text-danger">Rooms at capacity</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12 col-md-6 col-xl-6 d-flex order-1 order-xxl-1">
        <div class="card flex-fill">
            <div class="card-header">
                <h5 class="card-title mb-0">Room Occupancy Status</h5>
            </div>
            <div class="card-body d-flex">
                <div class="align-self-center w-100">
                    <div class="chart">
                        <canvas id="chartjs-dashboard-pie"></canvas>
                    </div>
                    <table class="table mb-0 mt-3">
                        <tbody>
                            <tr>
                                <td><span class="badge bg-primary">&nbsp;</span> Available Rooms</td>
                                <td class="text-end">{{ $availableRooms }}</td>
                            </tr>
                            <tr>
                                <td><span class="badge bg-warning">&nbsp;</span> Partially Occupied</td>
                                <td class="text-end">{{ $partiallyOccupied }}</td>
                            </tr>
                            <tr>
                                <td><span class="badge bg-danger">&nbsp;</span> Full Rooms</td>
                                <td class="text-end">{{ $fullRooms }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6 col-xl-6 d-flex order-2 order-xxl-2">
        <div class="card flex-fill w-100">
            <div class="card-header">
                <h5 class="card-title mb-0">Monthly Bookings</h5>
            </div>
            <div class="card-body d-flex w-100">
                <div class="align-self-center chart chart-lg">
                    <canvas id="chartjs-dashboard-bar"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12 col-lg-8 col-xxl-9 d-flex">
        <div class="card flex-fill">
            <div class="card-header">
                <h5 class="card-title mb-0">Recent Bookings</h5>
            </div>
            <table class="table table-hover my-0">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th class="d-none d-xl-table-cell">Room</th>
                        <th class="d-none d-xl-table-cell">Booking Date</th>
                        <th>Status</th>
                        <th class="d-none d-md-table-cell">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentBookings as $booking)
                    <tr>
                        <td>
                            @if($booking->user)
                                {{ $booking->user->name }}
                            @else
                                <span class="text-muted fst-italic">
                                    <i class="align-middle me-1" data-feather="user-x"></i> Deleted User
                                </span>
                            @endif
                        </td>
                        <td class="d-none d-xl-table-cell">
                            @if($booking->room)
                                {{ $booking->room->room_number }}
                            @else
                                <span class="text-muted fst-italic">
                                    <i class="align-middle me-1" data-feather="home"></i> Deleted Room
                                </span>
                            @endif
                        </td>
                        <td class="d-none d-xl-table-cell">{{ $booking->created_at->format('d M Y') }}</td>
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
                        <td class="d-none d-md-table-cell">
                            <a href="{{ route('admin.bookings.show', $booking->id) }}" class="btn btn-sm btn-primary">
                                <i class="align-middle me-1" data-feather="eye"></i> View
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4">
                            <i class="align-middle mb-2" data-feather="book" style="width: 48px; height: 48px;"></i>
                            <p class="mb-0">No recent bookings found</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="col-12 col-lg-4 col-xxl-3 d-flex">
        <div class="card flex-fill w-100">
            <div class="card-header">
                <h5 class="card-title mb-0">Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.rooms.create') }}" class="btn btn-primary">
                        <i class="align-middle me-2" data-feather="plus"></i> Add New Room
                    </a>
                    <a href="{{ route('admin.students.index') }}" class="btn btn-outline-primary">
                        <i class="align-middle me-2" data-feather="users"></i> Manage Students
                    </a>
                    <a href="{{ route('admin.settings') }}" class="btn btn-outline-primary">
                        <i class="align-middle me-2" data-feather="settings"></i> System Settings
                    </a>
                    <a href="{{ route('admin.rooms.index') }}" class="btn btn-outline-primary">
                        <i class="align-middle me-2" data-feather="grid"></i> Manage Rooms
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Pie chart for room occupancy
        new Chart(document.getElementById("chartjs-dashboard-pie"), {
            type: "pie",
            data: {
                labels: ["Available", "Partially Occupied", "Full"],
                datasets: [{
                    data: [{{ $availableRooms }}, {{ $partiallyOccupied }}, {{ $fullRooms }}],
                    backgroundColor: [
                        window.theme.primary,
                        window.theme.warning,
                        window.theme.danger
                    ],
                    borderWidth: 5
                }]
            },
            options: {
                responsive: !window.MSInputMethodContext,
                maintainAspectRatio: false,
                legend: {
                    display: false
                },
                cutoutPercentage: 0
            }
        });

        // Bar chart for monthly bookings
        new Chart(document.getElementById("chartjs-dashboard-bar"), {
            type: "bar",
            data: {
                labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
                datasets: [{
                    label: "Bookings",
                    backgroundColor: window.theme.primary,
                    borderColor: window.theme.primary,
                    hoverBackgroundColor: window.theme.primary,
                    hoverBorderColor: window.theme.primary,
                    data: {!! json_encode($monthlyBookings ?? [0,0,0,0,0,0,0,0,0,0,0,0]) !!},
                    barPercentage: .75,
                    categoryPercentage: .5
                }]
            },
            options: {
                maintainAspectRatio: false,
                legend: {
                    display: false
                },
                scales: {
                    yAxes: [{
                        gridLines: {
                            display: false
                        },
                        stacked: false,
                        ticks: {
                            stepSize: 1,
                            beginAtZero: true
                        }
                    }],
                    xAxes: [{
                        stacked: false,
                        gridLines: {
                            color: "transparent"
                        }
                    }]
                }
            }
        });
    });
</script>
@endpush