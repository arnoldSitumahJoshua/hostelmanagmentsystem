@extends('layouts.app')

@section('title', 'Room Details - Hostel Management System')

@section('content')
<div class="mb-3">
    <h1 class="h3 d-inline align-middle">Room Details</h1>
    <a href="{{ route('student.rooms.available') }}" class="btn btn-secondary float-end">
        <i class="align-middle" data-feather="arrow-left"></i> Back to Available Rooms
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

<div class="row">
    <div class="col-12 col-lg-8 mx-auto">
        {{-- Main Room Card --}}
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="card-title mb-0 text-white">
                    <i class="align-middle me-2" data-feather="home"></i>
                    Room {{ $room->room_number }}
                </h5>
            </div>
            <div class="card-body">
                {{-- Room Information Grid --}}
                <div class="row">
                    <div class="col-md-6">
                        <div class="card bg-light mb-3">
                            <div class="card-body">
                                <h6 class="card-title fw-bold">
                                    <i class="align-middle me-2" data-feather="info"></i>
                                    Room Information
                                </h6>
                                <table class="table table-sm table-borderless">
                                    <tr>
                                        <th width="40%">Room Number:</th>
                                        <td><strong class="text-primary">{{ $room->room_number }}</strong></td>
                                    </tr>
                                    <tr>
                                        <th>Block:</th>
                                        <td>
                                            @if($room->block)
                                                <strong>{{ $room->block->name }}</strong>
                                                <br>
                                                <small class="text-muted">
                                                    @if($room->block->gender_type == 'male')
                                                        <span class="badge bg-info">Male Only</span>
                                                    @elseif($room->block->gender_type == 'female')
                                                        <span class="badge bg-success">Female Only</span>
                                                    @else
                                                        <span class="badge bg-secondary">Mixed</span>
                                                    @endif
                                                </small>
                                            @else
                                                <span class="text-muted">{{ $room->building ?? 'Not specified' }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Floor:</th>
                                        <td>{{ $room->floor ?? 'Not specified' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Capacity:</th>
                                        <td><strong>{{ $room->capacity }}</strong> persons</td>
                                    </tr>
                                    <tr>
                                        <th>Currently Occupied:</th>
                                        <td>
                                            <span class="badge bg-{{ $room->current_occupants == $room->capacity ? 'danger' : 'success' }}">
                                                {{ $room->current_occupants }} / {{ $room->capacity }}
                                            </span>
                                        </td>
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
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        {{-- Furniture Card --}}
                        @if($room->hasFurniture())
                        <div class="card bg-light mb-3">
                            <div class="card-body">
                                <h6 class="card-title fw-bold">
                                    <i class="align-middle me-2" data-feather="package"></i>
                                    Furniture & Resources
                                </h6>
                                <div class="row text-center">
                                    @if($room->number_of_chairs > 0)
                                    <div class="col-4">
                                        <div class="p-2">
                                            <i class="align-middle mb-2" data-feather="users" style="width: 24px; height: 24px;"></i>
                                            <h5 class="mb-0">{{ $room->number_of_chairs }}</h5>
                                            <small class="text-muted">Chairs</small>
                                        </div>
                                    </div>
                                    @endif
                                    
                                    @if($room->number_of_desks > 0)
                                    <div class="col-4">
                                        <div class="p-2">
                                            <i class="align-middle mb-2" data-feather="book" style="width: 24px; height: 24px;"></i>
                                            <h5 class="mb-0">{{ $room->number_of_desks }}</h5>
                                            <small class="text-muted">Desks</small>
                                        </div>
                                    </div>
                                    @endif
                                    
                                    @if($room->number_of_keys > 0)
                                    <div class="col-4">
                                        <div class="p-2">
                                            <i class="align-middle mb-2" data-feather="key" style="width: 24px; height: 24px;"></i>
                                            <h5 class="mb-0">{{ $room->number_of_keys }}</h5>
                                            <small class="text-muted">Keys</small>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                                <hr class="my-2">
                                <small class="text-muted">
                                    <i class="align-middle me-1" data-feather="info"></i>
                                    Per student allocation
                                </small>
                            </div>
                        </div>
                        @endif

                        {{-- Amenities Card --}}
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="card-title fw-bold">
                                    <i class="align-middle me-2" data-feather="star"></i>
                                    Amenities
                                </h6>
                                <ul class="list-unstyled mb-0">
                                    <li class="mb-2">
                                        <i class="align-middle me-2 text-success" data-feather="check"></i>
                                        Bed with mattress
                                    </li>
                                    <li class="mb-2">
                                        <i class="align-middle me-2 text-success" data-feather="check"></i>
                                        Study table and chair
                                    </li>
                                    <li class="mb-2">
                                        <i class="align-middle me-2 text-success" data-feather="check"></i>
                                        Wardrobe
                                    </li>
                                    <li class="mb-2">
                                        <i class="align-middle me-2 text-success" data-feather="check"></i>
                                        24/7 electricity
                                    </li>
                                    <li class="mb-2">
                                        <i class="align-middle me-2 text-success" data-feather="check"></i>
                                        Wi-Fi connection
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                
                {{-- Description --}}
                @if($room->description)
                <div class="alert alert-secondary mt-3">
                    <i class="align-middle me-2" data-feather="file-text"></i>
                    {{ $room->description }}
                </div>
                @endif
                
                <hr>
                
                {{-- Roommate Visibility Section --}}
                <div class="row mt-3">
                    <div class="col-12">
                        <h5 class="mb-3">
                            <i class="align-middle me-2" data-feather="users"></i>
                            Room Occupancy
                        </h5>
                        
                        <div class="card">
                            <div class="card-header bg-light">
                                <div class="row">
                                    <div class="col-6">
                                        <strong>Bed</strong>
                                    </div>
                                    <div class="col-6">
                                        <strong>Student</strong>
                                    </div>
                                </div>
                            </div>
                            <div class="list-group list-group-flush">
                                @php
                                    $occupants = $room->current_occupants_list;
                                @endphp
                                
                                @for($i = 1; $i <= $room->capacity; $i++)
                                    @php
                                        $occupant = $occupants->firstWhere('bed_number', $i);
                                    @endphp
                                    
                                    <div class="list-group-item">
                                        <div class="row align-items-center">
                                            <div class="col-6">
                                                <span class="badge bg-secondary">Bed {{ $i }}</span>
                                            </div>
                                            <div class="col-6">
                                                @if($occupant)
                                                    <div class="d-flex align-items-center">
                                                        @if($occupant->avatar)
                                                            <img src="{{ asset('storage/' . $occupant->avatar) }}" 
                                                                 alt="{{ $occupant->name }}" 
                                                                 class="rounded-circle me-2" 
                                                                 style="width: 32px; height: 32px; object-fit: cover;">
                                                        @else
                                                            <div class="bg-secondary bg-opacity-10 rounded-circle me-2 d-flex align-items-center justify-content-center" 
                                                                 style="width: 32px; height: 32px;">
                                                                <i class="align-middle" data-feather="user" style="width: 16px; height: 16px;"></i>
                                                            </div>
                                                        @endif
                                                        <div>
                                                            <strong>{{ $occupant->name }}</strong>
                                                            <br>
                                                            <small class="text-muted">{{ $occupant->registration_number }}</small>
                                                        </div>
                                                        @if($occupant->gender)
                                                            <span class="ms-auto badge bg-{{ $occupant->gender == 'male' ? 'info' : ($occupant->gender == 'female' ? 'success' : 'secondary') }}">
                                                                {{ ucfirst($occupant->gender) }}
                                                            </span>
                                                        @endif
                                                    </div>
                                                @else
                                                    <span class="text-success">
                                                        <i class="align-middle me-1" data-feather="user-plus"></i>
                                                        Available
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endfor
                            </div>
                            
                            @if($room->current_occupants > 0)
                                <div class="card-footer bg-light text-muted small">
                                    <i class="align-middle me-1" data-feather="users"></i>
                                    {{ $room->current_occupants }} {{ Str::plural('student', $room->current_occupants) }} currently in this room
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                
                <hr class="mt-4">
                
                {{-- Booking Action --}}
                <div class="row">
                    <div class="col-12">
                        @if($room->beds_left > 0)
                            @if(isset($hasActiveBooking) && $hasActiveBooking)
                                <div class="alert alert-warning d-flex align-items-center">
                                    <i class="align-middle me-3" data-feather="alert-circle" style="width: 24px; height: 24px;"></i>
                                    <div>
                                        <strong>Active Booking Detected</strong>
                                        <br>
                                        You already have an active booking for Room {{ $activeBooking->room->room_number ?? 'another room' }}.
                                        Please cancel it first to book this room.
                                    </div>
                                </div>
                                <a href="{{ route('student.bookings') }}" class="btn btn-primary w-100">
                                    <i class="align-middle me-2" data-feather="book"></i>
                                    View My Bookings
                                </a>
                            @else
                                <form action="{{ route('student.rooms.book', $room->id) }}" method="POST">
                                    @csrf
                                    <div class="alert alert-info d-flex align-items-center">
                                        <i class="align-middle me-3" data-feather="info" style="width: 24px; height: 24px;"></i>
                                        <div>
                                            <strong>Booking Information</strong>
                                            <br>
                                            By booking this room, you agree to the hostel rules and regulations.
                                            @if($room->current_occupants > 0)
                                                <br>
                                                <small>You will be sharing the room with {{ $room->current_occupants }} other {{ Str::plural('student', $room->current_occupants) }}.</small>
                                            @endif
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-success btn-lg w-100" 
                                            onclick="return confirmBooking('{{ $room->room_number }}')">
                                        <i class="align-middle me-2" data-feather="check-circle"></i>
                                        Book This Room Now
                                    </button>
                                </form>
                            @endif
                        @else
                            <div class="alert alert-danger d-flex align-items-center">
                                <i class="align-middle me-3" data-feather="alert-circle" style="width: 24px; height: 24px;"></i>
                                <div>
                                    <strong>Room Full</strong>
                                    <br>
                                    This room is currently at maximum capacity. Please check other available rooms.
                                </div>
                            </div>
                            <a href="{{ route('student.rooms.available') }}" class="btn btn-primary w-100">
                                <i class="align-middle me-2" data-feather="home"></i>
                                View Other Available Rooms
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function confirmBooking(roomNumber) {
        event.preventDefault();
        var form = event.target.form || event.target.closest('form');
        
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