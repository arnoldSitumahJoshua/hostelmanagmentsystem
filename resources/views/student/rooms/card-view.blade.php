@extends('layouts.app')

@section('title', 'Available Rooms - Hostel Management System')

@section('content')
<div class="mb-3">
    <h1 class="h3 d-inline align-middle">Available Rooms</h1>
    <span class="badge bg-info ms-2">{{ $availableRooms->total() }} rooms available</span>
    
    <div class="float-end">
        <a href="{{ route('student.rooms.available') }}" class="btn btn-outline-primary btn-sm">
            <i class="align-middle me-1" data-feather="list"></i> Table View
        </a>
        <a href="{{ route('student.rooms.card-view') }}" class="btn btn-primary btn-sm">
            <i class="align-middle me-1" data-feather="grid"></i> Card View
        </a>
    </div>
</div>

{{-- Filter Section (same as before) --}}

<div class="row">
    @forelse($availableRooms as $room)
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-header bg-primary text-white">
                <h5 class="card-title mb-0 text-white">
                    <i class="align-middle me-2" data-feather="home"></i>
                    Room {{ $room->room_number }}
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <span class="badge bg-info">{{ $room->block->name ?? 'No Block' }}</span>
                    <span class="badge bg-secondary">{{ $room->floor ?? 'N/A' }}</span>
                    @if($room->block)
                        @if($room->block->gender_type == 'male')
                            <span class="badge bg-info">Male Only</span>
                        @elseif($room->block->gender_type == 'female')
                            <span class="badge bg-success">Female Only</span>
                        @else
                            <span class="badge bg-secondary">Mixed</span>
                        @endif
                    @endif
                </div>
                
                <table class="table table-sm table-borderless">
                    <tr>
                        <th>Capacity:</th>
                        <td>{{ $room->capacity }} Persons</td>
                    </tr>
                    <tr>
                        <th>Occupied:</th>
                        <td>{{ $room->current_occupants }}</td>
                    </tr>
                    <tr>
                        <th>Beds Left:</th>
                        <td>
                            <span class="badge {{ $room->beds_left > 2 ? 'bg-success' : ($room->beds_left > 0 ? 'bg-warning' : 'bg-danger') }}">
                                {{ $room->beds_left }}
                            </span>
                        </td>
                    </tr>
                </table>
                
                @if($room->hasFurniture())
                <hr>
                <div class="row text-center small">
                    @if($room->number_of_chairs > 0)
                    <div class="col-4">
                        <i class="align-middle" data-feather="users"></i>
                        <span>{{ $room->number_of_chairs }} Chairs</span>
                    </div>
                    @endif
                    @if($room->number_of_desks > 0)
                    <div class="col-4">
                        <i class="align-middle" data-feather="book"></i>
                        <span>{{ $room->number_of_desks }} Desks</span>
                    </div>
                    @endif
                    @if($room->number_of_keys > 0)
                    <div class="col-4">
                        <i class="align-middle" data-feather="key"></i>
                        <span>{{ $room->number_of_keys }} Keys</span>
                    </div>
                    @endif
                </div>
                @endif
            </div>
            <div class="card-footer bg-transparent">
                <div class="btn-group w-100" role="group">
                    <a href="{{ route('student.rooms.show', $room->id) }}" 
                       class="btn btn-outline-primary">
                        <i class="align-middle me-1" data-feather="eye"></i> View
                    </a>
                    
                    @if($room->beds_left > 0)
                        @if(isset($hasActiveBooking) && $hasActiveBooking)
                            <button class="btn btn-outline-secondary" disabled>
                                <i class="align-middle me-1" data-feather="alert-circle"></i> Booked
                            </button>
                        @else
                            <form action="{{ route('student.rooms.book', $room->id) }}" method="POST" style="display: inline;" 
                                  onsubmit="return confirmBooking.call(this, event, '{{ $room->room_number }}')">
                                @csrf
                                <button type="submit" class="btn btn-success">
                                    <i class="align-middle me-1" data-feather="check-circle"></i> Book
                                </button>
                            </form>
                        @endif
                    @else
                        <button class="btn btn-outline-secondary" disabled>
                            <i class="align-middle me-1" data-feather="x-circle"></i> Full
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="text-center py-5">
            <i class="align-middle mb-3" data-feather="home" style="width: 64px; height: 64px; color: #ccc;"></i>
            <h5>No Rooms Available</h5>
            <p class="text-muted">No rooms match your current filters. Try adjusting your criteria.</p>
            <a href="{{ route('student.rooms.available') }}" class="btn btn-primary">
                <i class="align-middle me-2" data-feather="refresh-cw"></i> Clear Filters
            </a>
        </div>
    </div>
    @endforelse
</div>

<div class="mt-3">
    {{ $availableRooms->withQueryString()->links() }}
</div>
@endsection

@push('scripts')
<script>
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