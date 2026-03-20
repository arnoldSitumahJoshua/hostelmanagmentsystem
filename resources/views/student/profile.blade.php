@extends('layouts.app')

@section('title', 'My Profile - Hostel Management System')

@section('content')
<div class="mb-3">
    <h1 class="h3 d-inline align-middle">My Profile</h1>
</div>

<div class="row">
    <div class="col-md-4 col-xl-3">
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="card-title mb-0">Profile Details</h5>
            </div>
            <div class="card-body text-center">
                @if($user->avatar)
                    <img src="{{ asset('storage/' . $user->avatar) }}" 
                         alt="{{ $user->name }}" 
                         class="img-fluid rounded-circle mb-2" 
                         style="width: 128px; height: 128px; object-fit: cover;">
                @else
                    <img src="{{ asset('img/avatars/avatar.jpg') }}" 
                         alt="{{ $user->name }}" 
                         class="img-fluid rounded-circle mb-2" 
                         width="128" height="128">
                @endif
                <h5 class="card-title mb-0">{{ $user->name }}</h5>
                <div class="text-muted mb-2">Student</div>
                
                @if($user->avatar)
                <div class="mt-2">
                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="document.getElementById('avatar-input').click();">
                        <i class="align-middle" data-feather="camera"></i> Change Photo
                    </button>
                </div>
                @endif
            </div>
            <hr class="my-0" />
            <div class="card-body">
                <h5 class="h6 card-title">About</h5>
                <ul class="list-unstyled mb-0">
                    <li class="mb-1">
                        <span data-feather="user" class="feather-sm me-1"></span> 
                        Gender: <strong>{{ ucfirst($user->gender ?? 'Not specified') }}</strong>
                    </li>
                    <li class="mb-1">
                        <span data-feather="mail" class="feather-sm me-1"></span> 
                        Email: <a href="#">{{ $user->email }}</a>
                    </li>
                    <li class="mb-1">
                        <span data-feather="hash" class="feather-sm me-1"></span> 
                        Reg No: <strong>{{ $user->registration_number }}</strong>
                    </li>
                    <li class="mb-1">
                        <span data-feather="phone" class="feather-sm me-1"></span> 
                        Phone: {{ $user->phone ?? 'Not provided' }}
                    </li>
                    <li class="mb-1">
                        <span data-feather="map-pin" class="feather-sm me-1"></span> 
                        Address: {{ $user->address ?? 'Not provided' }}
                    </li>
                </ul>
            </div>
            <hr class="my-0" />
            <div class="card-body">
                <h5 class="h6 card-title">Statistics</h5>
                <ul class="list-unstyled mb-0">
                    <li class="mb-1">
                        <span data-feather="book" class="feather-sm me-1"></span> 
                        Total Bookings: <strong>{{ $bookingsCount }}</strong>
                    </li>
                    <li class="mb-1">
                        <span data-feather="calendar" class="feather-sm me-1"></span> 
                        Member Since: <strong>{{ $user->created_at->format('M Y') }}</strong>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="col-md-8 col-xl-9">
        {{-- Avatar Upload Card --}}
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="card-title mb-0">Profile Photo</h5>
            </div>
            <div class="card-body">
                <form id="avatar-form" action="{{ route('student.profile.avatar') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row align-items-center">
                        <div class="col-md-3 text-center mb-3 mb-md-0">
                            @if($user->avatar)
                                <img src="{{ asset('storage/' . $user->avatar) }}" 
                                     alt="{{ $user->name }}" 
                                     class="rounded-circle img-thumbnail" 
                                     style="width: 100px; height: 100px; object-fit: cover;">
                            @else
                                <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center" 
                                     style="width: 100px; height: 100px;">
                                    <i class="align-middle" data-feather="user" style="width: 48px; height: 48px;"></i>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-9">
                            <div class="mb-3">
                                <label for="avatar" class="form-label">Upload New Photo</label>
                                <input type="file" class="form-control @error('avatar') is-invalid @enderror" 
                                       name="avatar" id="avatar-input" accept="image/*">
                                @error('avatar')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">
                                    Allowed formats: JPEG, PNG, JPG, GIF (Max: 2MB)
                                </small>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary" id="upload-btn" disabled>
                                    <i class="align-middle me-2" data-feather="upload"></i> Upload Photo
                                </button>
                                @if($user->avatar)
                                    <button type="button" class="btn btn-danger" onclick="confirmRemoveAvatar()">
                                        <i class="align-middle me-2" data-feather="trash-2"></i> Remove Photo
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </form>
                
                @if($user->avatar)
                <form id="remove-avatar-form" action="{{ route('student.profile.avatar.remove') }}" method="POST" class="d-none">
                    @csrf
                    @method('DELETE')
                </form>
                @endif
            </div>
        </div>

        {{-- Edit Profile Form --}}
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Edit Profile Information</h5>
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

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        <div class="alert-message">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('student.profile.update') }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text" class="form-control" name="name" value="{{ old('name', $user->name) }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" value="{{ $user->email }}" disabled readonly>
                                <small class="text-muted">Email cannot be changed</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Registration Number</label>
                                <input type="text" class="form-control" value="{{ $user->registration_number }}" disabled readonly>
                                <small class="text-muted">Registration number cannot be changed</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Phone Number</label>
                                <input type="text" class="form-control" name="phone" value="{{ old('phone', $user->phone) }}">
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <textarea class="form-control" name="address" rows="2">{{ old('address', $user->address) }}</textarea>
                    </div>
                    
                    <hr class="my-4">
                    <h5 class="mb-3">Change Password</h5>
                    <p class="text-muted small">Leave blank if you don't want to change your password</p>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Current Password</label>
                                <input type="password" class="form-control" name="current_password">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">New Password</label>
                                <input type="password" class="form-control" name="new_password">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Confirm New Password</label>
                                <input type="password" class="form-control" name="new_password_confirmation">
                            </div>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Update Profile</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Enable upload button when file is selected
    document.getElementById('avatar-input').addEventListener('change', function(e) {
        const uploadBtn = document.getElementById('upload-btn');
        if (this.files.length > 0) {
            uploadBtn.disabled = false;
            
            // Show image preview
            const file = this.files[0];
            const reader = new FileReader();
            reader.onload = function(e) {
                // Find or create preview element
                let preview = document.querySelector('.avatar-preview');
                if (!preview) {
                    const previewContainer = document.querySelector('.col-md-3.text-center');
                    preview = document.createElement('img');
                    preview.className = 'rounded-circle img-thumbnail avatar-preview';
                    preview.style.width = '100px';
                    preview.style.height = '100px';
                    preview.style.objectFit = 'cover';
                    
                    // Replace existing content
                    previewContainer.innerHTML = '';
                    previewContainer.appendChild(preview);
                }
                preview.src = e.target.result;
            }
            reader.readAsDataURL(file);
        } else {
            uploadBtn.disabled = true;
        }
    });

    // Confirm before removing avatar
    function confirmRemoveAvatar() {
        Swal.fire({
            icon: 'warning',
            title: 'Remove Profile Photo',
            text: 'Are you sure you want to remove your profile photo?',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, remove it!'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('remove-avatar-form').submit();
            }
        });
    }
</script>
@endpush