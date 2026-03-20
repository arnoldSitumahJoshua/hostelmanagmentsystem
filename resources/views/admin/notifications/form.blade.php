@extends('layouts.app')

@section('title', isset($notification) ? 'Edit Notification' : 'Create Notification')

@section('content')
<div class="mb-3">
    <h1 class="h3 d-inline align-middle">{{ isset($notification) ? 'Edit Notification' : 'Create New Notification' }}</h1>
</div>

<div class="row">
    <div class="col-12 col-lg-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">{{ isset($notification) ? 'Edit Notification Details' : 'Notification Information' }}</h5>
                <h6 class="card-subtitle text-muted">Send announcements to students and staff</h6>
            </div>
            <div class="card-body">
                <form action="{{ isset($notification) ? route('admin.notifications.update', $notification->id) : route('admin.notifications.store') }}" 
                      method="POST">
                    @csrf
                    @if(isset($notification))
                        @method('PUT')
                    @endif
                    
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label class="form-label">Notification Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                       name="title" value="{{ old('title', $notification->title ?? '') }}" 
                                       placeholder="e.g., Maintenance Notice, Holiday Announcement" required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Notification Type <span class="text-danger">*</span></label>
                                <select class="form-select @error('type') is-invalid @enderror" name="type" required>
                                    <option value="info" {{ old('type', $notification->type ?? '') == 'info' ? 'selected' : '' }}>Info (Blue)</option>
                                    <option value="success" {{ old('type', $notification->type ?? '') == 'success' ? 'selected' : '' }}>Success (Green)</option>
                                    <option value="warning" {{ old('type', $notification->type ?? '') == 'warning' ? 'selected' : '' }}>Warning (Yellow)</option>
                                    <option value="danger" {{ old('type', $notification->type ?? '') == 'danger' ? 'selected' : '' }}>Urgent (Red)</option>
                                </select>
                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Message <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('message') is-invalid @enderror" 
                                  name="message" rows="5" 
                                  placeholder="Enter your notification message here..." required>{{ old('message', $notification->message ?? '') }}</textarea>
                        @error('message')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">You can use plain text. Maximum 1000 characters.</small>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Target Audience <span class="text-danger">*</span></label>
                                <select class="form-select @error('target_audience') is-invalid @enderror" name="target_audience" id="target_audience" required>
                                    <option value="all" {{ old('target_audience', $notification->target_audience ?? '') == 'all' ? 'selected' : '' }}>Everyone (All Users)</option>
                                    <option value="students" {{ old('target_audience', $notification->target_audience ?? '') == 'students' ? 'selected' : '' }}>Students Only</option>
                                    <option value="staff" {{ old('target_audience', $notification->target_audience ?? '') == 'staff' ? 'selected' : '' }}>Staff Only</option>
                                    <option value="specific" {{ old('target_audience', $notification->target_audience ?? '') == 'specific' ? 'selected' : '' }}>Specific Users</option>
                                </select>
                                @error('target_audience')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Schedule (Optional)</label>
                                <input type="datetime-local" class="form-control @error('scheduled_at') is-invalid @enderror" 
                                       name="scheduled_at" value="{{ old('scheduled_at', isset($notification) && $notification->scheduled_at ? $notification->scheduled_at->format('Y-m-d\TH:i') : '') }}">
                                @error('scheduled_at')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Leave empty to send immediately</small>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Expires (Optional)</label>
                                <input type="datetime-local" class="form-control @error('expires_at') is-invalid @enderror" 
                                       name="expires_at" value="{{ old('expires_at', isset($notification) && $notification->expires_at ? $notification->expires_at->format('Y-m-d\TH:i') : '') }}">
                                @error('expires_at')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Notification will auto-hide after this date</small>
                            </div>
                        </div>
                    </div>
                    
                    {{-- Specific Users Selection --}}
                    <div id="specificUsersSection" class="mb-3 p-3 bg-light rounded border" 
                         style="{{ old('target_audience', $notification->target_audience ?? '') == 'specific' ? '' : 'display: none;' }}">
                        <label class="form-label fw-bold">Select Recipients <span class="text-danger">*</span></label>
                        <div class="row">
                            @forelse($users as $user)
                                <div class="col-md-4 mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" 
                                               name="specific_users[]" 
                                               value="{{ $user->id }}" 
                                               id="user_{{ $user->id }}"
                                               {{ in_array($user->id, old('specific_users', $selectedUsers ?? [])) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="user_{{ $user->id }}">
                                            <strong>{{ $user->name }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $user->email }}</small>
                                        </label>
                                    </div>
                                </div>
                            @empty
                                <div class="col-12">
                                    <p class="text-muted">No users available</p>
                                </div>
                            @endforelse
                        </div>
                        <div class="mt-2">
                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="selectAllUsers()">
                                <i class="align-middle me-1" data-feather="check-square"></i> Select All
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="deselectAllUsers()">
                                <i class="align-middle me-1" data-feather="square"></i> Deselect All
                            </button>
                        </div>
                        @error('specific_users')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" name="is_active" id="is_active" 
                                           value="1" {{ old('is_active', $notification->is_active ?? true) ? 'checked' : '' }}>
                                    <label class="form-check-label fw-bold" for="is_active">
                                        <i class="align-middle me-1" data-feather="check-circle"></i> Active
                                    </label>
                                </div>
                                <small class="text-muted ms-4">Inactive notifications won't be visible to users</small>
                            </div>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="align-middle me-2" data-feather="send"></i>
                            {{ isset($notification) ? 'Update Notification' : 'Send Notification' }}
                        </button>
                        <a href="{{ route('admin.notifications.index') }}" class="btn btn-secondary">
                            <i class="align-middle me-2" data-feather="x"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Toggle specific users section based on audience selection
    document.getElementById('target_audience').addEventListener('change', function() {
        const specificSection = document.getElementById('specificUsersSection');
        if (this.value === 'specific') {
            specificSection.style.display = 'block';
        } else {
            specificSection.style.display = 'none';
        }
    });

    // Select all users
    function selectAllUsers() {
        document.querySelectorAll('input[name="specific_users[]"]').forEach(checkbox => {
            checkbox.checked = true;
        });
    }

    // Deselect all users
    function deselectAllUsers() {
        document.querySelectorAll('input[name="specific_users[]"]').forEach(checkbox => {
            checkbox.checked = false;
        });
    }

    // Validate schedule and expiry dates
    document.querySelector('form').addEventListener('submit', function(e) {
        const scheduledAt = document.querySelector('input[name="scheduled_at"]').value;
        const expiresAt = document.querySelector('input[name="expires_at"]').value;
        
        if (scheduledAt && expiresAt && new Date(scheduledAt) >= new Date(expiresAt)) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Invalid Dates',
                text: 'Expiry date must be after the scheduled date!'
            });
        }
    });
</script>
@endpush
@endsection