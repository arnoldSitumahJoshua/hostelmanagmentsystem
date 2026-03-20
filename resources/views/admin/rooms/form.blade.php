@extends('layouts.app')

@section('title', isset($room) ? 'Edit Room' : 'Create Room' . ' - Hostel Management System')

@section('content')
<div class="mb-3">
    <h1 class="h3 d-inline align-middle">{{ isset($room) ? 'Edit Room' : 'Create New Room' }}</h1>
</div>

<div class="row">
    <div class="col-12 col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">{{ isset($room) ? 'Edit Room Details' : 'Room Information' }}</h5>
                <h6 class="card-subtitle text-muted">Default room capacity: {{ $defaultCapacity ?? 4 }}</h6>
            </div>
            <div class="card-body">
                <form action="{{ isset($room) ? route('admin.rooms.update', $room->id) : route('admin.rooms.store') }}" 
                      method="POST">
                    @csrf
                    @if(isset($room))
                        @method('PUT')
                    @endif
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Room Number <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('room_number') is-invalid @enderror" 
                                       name="room_number" value="{{ old('room_number', $room->room_number ?? '') }}" 
                                       placeholder="e.g., A101" required>
                                @error('room_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Block <span class="text-danger">*</span></label>
                                <select class="form-select @error('block_id') is-invalid @enderror" name="block_id" required>
                                    <option value="">Select Block</option>
                                    @foreach($blocks as $block)
                                        <option value="{{ $block->id }}" 
                                            {{ old('block_id', $room->block_id ?? $selectedBlockId ?? '') == $block->id ? 'selected' : '' }}
                                            data-gender="{{ $block->gender_type }}">
                                            {{ $block->name }} ({{ $block->code }}) - 
                                            @if($block->gender_type == 'male')
                                                <span class="badge bg-info">Male Only</span>
                                            @elseif($block->gender_type == 'female')
                                                <span class="badge bg-success">Female Only</span>
                                            @else
                                                <span class="badge bg-secondary">Mixed</span>
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                                @error('block_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Floor</label>
                                <select class="form-select @error('floor') is-invalid @enderror" name="floor">
                                    <option value="">Select Floor</option>
                                    <option value="Ground Floor" {{ old('floor', $room->floor ?? '') == 'Ground Floor' ? 'selected' : '' }}>Ground Floor</option>
                                    <option value="1st Floor" {{ old('floor', $room->floor ?? '') == '1st Floor' ? 'selected' : '' }}>1st Floor</option>
                                    <option value="2nd Floor" {{ old('floor', $room->floor ?? '') == '2nd Floor' ? 'selected' : '' }}>2nd Floor</option>
                                    <option value="3rd Floor" {{ old('floor', $room->floor ?? '') == '3rd Floor' ? 'selected' : '' }}>3rd Floor</option>
                                    <option value="4th Floor" {{ old('floor', $room->floor ?? '') == '4th Floor' ? 'selected' : '' }}>4th Floor</option>
                                    <option value="5th Floor" {{ old('floor', $room->floor ?? '') == '5th Floor' ? 'selected' : '' }}>5th Floor</option>
                                </select>
                                @error('floor')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Capacity <span class="text-danger">*</span></label>
                                <select class="form-select @error('capacity') is-invalid @enderror" 
                                        name="capacity" required>
                                    <option value="">Select Capacity</option>
                                    <option value="2" {{ old('capacity', $room->capacity ?? $defaultCapacity) == 2 ? 'selected' : '' }}>2 Persons</option>
                                    <option value="3" {{ old('capacity', $room->capacity ?? $defaultCapacity) == 3 ? 'selected' : '' }}>3 Persons</option>
                                    <option value="4" {{ old('capacity', $room->capacity ?? $defaultCapacity) == 4 ? 'selected' : '' }}>4 Persons</option>
                                    <option value="5" {{ old('capacity', $room->capacity ?? $defaultCapacity) == 5 ? 'selected' : '' }}>5 Persons</option>
                                    <option value="6" {{ old('capacity', $room->capacity ?? $defaultCapacity) == 6 ? 'selected' : '' }}>6 Persons</option>
                                    <option value="8" {{ old('capacity', $room->capacity ?? $defaultCapacity) == 8 ? 'selected' : '' }}>8 Persons</option>
                                </select>
                                @error('capacity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="mb-3">
                                <div class="form-check mt-4">
                                    <input type="checkbox" class="form-check-input" name="track_furniture" id="track_furniture" 
                                           value="1" {{ old('track_furniture', $room->track_furniture ?? $defaultTrackFurniture ?? true) ? 'checked' : '' }}>
                                    <label class="form-check-label fw-bold" for="track_furniture">
                                        <i class="align-middle me-1" data-feather="package"></i> Track Furniture
                                    </label>
                                </div>
                                <small class="text-muted">Enable furniture tracking for this room</small>
                            </div>
                        </div>
                    </div>
                    
                    {{-- Furniture Fields (conditionally displayed) --}}
                    <div id="furnitureFields" class="mt-3 p-3 bg-light rounded" 
                         style="{{ old('track_furniture', $room->track_furniture ?? $defaultTrackFurniture ?? true) ? '' : 'display: none;' }}">
                        <h6 class="mb-3">
                            <i class="align-middle me-2" data-feather="grid"></i>
                            Furniture & Resources
                        </h6>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">
                                        <i class="align-middle me-1" data-feather="users"></i> Number of Chairs
                                    </label>
                                    <input type="number" class="form-control @error('number_of_chairs') is-invalid @enderror" 
                                           name="number_of_chairs" value="{{ old('number_of_chairs', $room->number_of_chairs ?? $defaultChairsPerRoom ?? 4) }}" 
                                           min="0" max="20">
                                    @error('number_of_chairs')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">Per student allocation</small>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">
                                        <i class="align-middle me-1" data-feather="book"></i> Number of Desks
                                    </label>
                                    <input type="number" class="form-control @error('number_of_desks') is-invalid @enderror" 
                                           name="number_of_desks" value="{{ old('number_of_desks', $room->number_of_desks ?? $defaultDesksPerRoom ?? 4) }}" 
                                           min="0" max="20">
                                    @error('number_of_desks')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">
                                        <i class="align-middle me-1" data-feather="key"></i> Number of Keys
                                    </label>
                                    <input type="number" class="form-control @error('number_of_keys') is-invalid @enderror" 
                                           name="number_of_keys" value="{{ old('number_of_keys', $room->number_of_keys ?? $defaultKeysPerRoom ?? 2) }}" 
                                           min="0" max="10">
                                    @error('number_of_keys')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <small class="text-muted">
                            <i class="align-middle me-1" data-feather="info"></i>
                            These quantities will be visible to students when viewing room details
                        </small>
                    </div>
                    
                    @if(isset($room))
                    <hr>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="align-middle me-1" data-feather="users"></i> Current Occupants
                                </label>
                                <input type="number" class="form-control @error('current_occupants') is-invalid @enderror" 
                                       name="current_occupants" value="{{ old('current_occupants', $room->current_occupants) }}" 
                                       min="0" max="{{ $room->capacity }}">
                                @error('current_occupants')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Number of students currently assigned</small>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <div class="form-check mt-4">
                                    <input type="checkbox" class="form-check-input" name="is_active" id="is_active" 
                                           value="1" {{ old('is_active', $room->is_active ?? true) ? 'checked' : '' }}>
                                    <label class="form-check-label fw-bold" for="is_active">
                                        <i class="align-middle me-1" data-feather="check-circle"></i> Active
                                    </label>
                                    <small class="d-block text-muted">Room is available for booking</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    @else
                    <div class="mb-3">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" name="is_active" id="is_active" 
                                   value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                            <label class="form-check-label fw-bold" for="is_active">
                                <i class="align-middle me-1" data-feather="check-circle"></i> Active
                            </label>
                            <small class="d-block text-muted">Room is available for booking</small>
                        </div>
                    </div>
                    @endif
                    
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="align-middle me-1" data-feather="file-text"></i> Description
                        </label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  name="description" rows="3" 
                                  placeholder="Enter any additional information about the room">{{ old('description', $room->description ?? '') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="align-middle me-2" data-feather="save"></i>
                            {{ isset($room) ? 'Update Room' : 'Create Room' }}
                        </button>
                        <a href="{{ route('admin.rooms.index') }}" class="btn btn-secondary">
                            <i class="align-middle me-2" data-feather="x"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="align-middle me-2" data-feather="info"></i>
                    Room Information Guide
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-4">
                    <h6 class="fw-bold">
                        <i class="align-middle me-2" data-feather="hash"></i>
                        Room Number Format:
                    </h6>
                    <p>Use format like <code>A101</code> where:</p>
                    <ul class="small">
                        <li><strong>A</strong> = Block code</li>
                        <li><strong>1</strong> = Floor number</li>
                        <li><strong>01</strong> = Room number on that floor</li>
                    </ul>
                </div>
                
                <hr>
                
                <div class="mb-4">
                    <h6 class="fw-bold">
                        <i class="align-middle me-2" data-feather="package"></i>
                        Furniture Tracking:
                    </h6>
                    <p>When enabled, you can specify:</p>
                    <ul class="small">
                        <li><strong>Chairs</strong> - Number of chairs in the room</li>
                        <li><strong>Desks</strong> - Number of study desks</li>
                        <li><strong>Keys</strong> - Number of keys available</li>
                    </ul>
                    <div class="alert alert-info py-2 small">
                        <i class="align-middle me-1" data-feather="info"></i>
                        Students can see these details when viewing room information.
                    </div>
                </div>
                
                <hr>
                
                <div class="mb-4">
                    <h6 class="fw-bold">
                        <i class="align-middle me-2" data-feather="settings"></i>
                        Default Settings:
                    </h6>
                    <table class="table table-sm small">
                        <tr>
                            <th>Capacity:</th>
                            <td><strong>{{ $defaultCapacity ?? 4 }}</strong> persons</td>
                        </tr>
                        <tr>
                            <th>Chairs:</th>
                            <td><strong>{{ $defaultChairsPerRoom ?? 4 }}</strong></td>
                        </tr>
                        <tr>
                            <th>Desks:</th>
                            <td><strong>{{ $defaultDesksPerRoom ?? 4 }}</strong></td>
                        </tr>
                        <tr>
                            <th>Keys:</th>
                            <td><strong>{{ $defaultKeysPerRoom ?? 2 }}</strong></td>
                        </tr>
                    </table>
                    <p class="small text-muted">
                        These can be changed in <a href="{{ route('admin.settings') }}">System Settings</a>
                    </p>
                </div>
                
                <hr>
                
                <div>
                    <h6 class="fw-bold">
                        <i class="align-middle me-2" data-feather="alert-triangle"></i>
                        Important Notes:
                    </h6>
                    <ul class="small">
                        <li>Room numbers must be unique across the system</li>
                        <li>Full rooms are automatically disabled for booking</li>
                        <li>Students cannot book rooms that are full</li>
                        <li>Furniture quantities help with inventory management</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Toggle furniture fields based on checkbox
    document.getElementById('track_furniture').addEventListener('change', function() {
        const furnitureFields = document.getElementById('furnitureFields');
        if (this.checked) {
            furnitureFields.style.display = 'block';
        } else {
            furnitureFields.style.display = 'none';
        }
    });

    // Preview room number format
    document.querySelector('input[name="room_number"]').addEventListener('input', function() {
        const value = this.value.toUpperCase();
        this.value = value;
    });
</script>
@endpush
@endsection