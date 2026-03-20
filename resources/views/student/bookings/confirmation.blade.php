@extends('layouts.app')

@section('title', 'Booking Confirmation - Hostel Management System')

@section('content')
<div class="mb-3">
    <h1 class="h3 d-inline align-middle">Booking Confirmation</h1>
</div>

<div class="row">
    <div class="col-12 col-lg-8 mx-auto">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="card-title mb-0 text-white">
                    <i class="align-middle me-2" data-feather="check-circle"></i> 
                    Booking Confirmed Successfully!
                </h5>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <i class="align-middle text-success" data-feather="check-circle" style="width: 64px; height: 64px;"></i>
                    <h4 class="mt-3">Thank you for booking with us!</h4>
                    <p class="text-muted">Your booking has been confirmed. Please find the details below.</p>
                </div>
                
                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="card-title">Booking Summary</h6>
                                <table class="table table-borderless">
                                    <tr>
                                        <th>Room Number:</th>
                                        <td><strong>{{ $booking->room->room_number }}</strong></td>
                                    </tr>
                                    <tr>
                                        <th>Booking Date:</th>
                                        <td>{{ $booking->created_at->format('d M Y, h:i A') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Status:</th>
                                        <td>
                                            <span class="badge bg-success">{{ $booking->status }}</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Check-in Date:</th>
                                        <td>{{ $booking->check_in_date ? $booking->check_in_date->format('d M Y') : 'Not set' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Check-out Date:</th>
                                        <td>{{ $booking->check_out_date ? $booking->check_out_date->format('d M Y') : 'Not set' }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="card-title">Room Details</h6>
                                <table class="table table-borderless">
                                    <tr>
                                        <th>Capacity:</th>
                                        <td>{{ $booking->room->capacity }} persons</td>
                                    </tr>
                                    <tr>
                                        <th>Occupied Beds:</th>
                                        <td>{{ $booking->room->current_occupants }}</td>
                                    </tr>
                                    <tr>
                                        <th>Available Beds:</th>
                                        <td>{{ $booking->room->beds_left }}</td>
                                    </tr>
                                    <tr>
                                        <th>Floor:</th>
                                        <td>{{ $booking->room->floor ?? 'Ground Floor' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Building:</th>
                                        <td>{{ $booking->room->building ?? 'Main Building' }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="alert alert-info">
                            <i class="align-middle me-2" data-feather="info"></i>
                            Please note that this booking is subject to hostel rules and regulations. 
                            You will need to present your student ID at the reception upon check-in.
                        </div>
                    </div>
                </div>
                
                <div class="row mt-4">
                    <div class="col-12 text-center">
                        <a href="{{ route('student.dashboard') }}" class="btn btn-primary me-2">
                            <i class="align-middle me-2" data-feather="home"></i>Go to Dashboard
                        </a>
                        <a href="{{ route('student.bookings') }}" class="btn btn-outline-primary">
                            <i class="align-middle me-2" data-feather="book"></i>View My Bookings
                        </a>
                        <button onclick="window.print()" class="btn btn-outline-secondary ms-2">
                            <i class="align-middle me-2" data-feather="printer"></i>Print
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection