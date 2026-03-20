@extends('layouts.app')

@section('title', isset($student) ? 'Edit Student' : 'Create Student' . ' - Hostel Management System')

@section('content')
<div class="mb-3">
    <h1 class="h3 d-inline align-middle">{{ isset($student) ? 'Edit Student' : 'Create New Student' }}</h1>
</div>

<div class="row">
    <div class="col-12 col-lg-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">{{ isset($student) ? 'Edit Student Details' : 'Student Information' }}</h5>
            </div>
            <div class="card-body">
                <form action="{{ isset($student) ? route('admin.students.update', $student->id) : route('admin.students.store') }}" 
                      method="POST" enctype="multipart/form-data">
                    @csrf
                    @if(isset($student))
                        @method('PUT')
                    @endif
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Full Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                       name="name" value="{{ old('name', $student->name ?? '') }}" 
                                       placeholder="Enter student's full name" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Registration Number <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('registration_number') is-invalid @enderror" 
                                       name="registration_number" value="{{ old('registration_number', $student->registration_number ?? '') }}" 
                                       placeholder="e.g., STU2024001" required>
                                @error('registration_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                       name="email" value="{{ old('email', $student->email ?? '') }}" 
                                       placeholder="student@example.com" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Gender <span class="text-danger">*</span></label>
                                    <select class="form-select @error('gender') is-invalid @enderror" name="gender" required>
                                        <option value="">Select Gender</option>
                                        <option value="male" {{ old('gender', $student->gender ?? '') == 'male' ? 'selected' : '' }}>Male</option>
                                        <option value="female" {{ old('gender', $student->gender ?? '') == 'female' ? 'selected' : '' }}>Female</option>
                                        <option value="other" {{ old('gender', $student->gender ?? '') == 'other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                    @error('gender')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Phone Number</label>
                                <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                                       name="phone" value="{{ old('phone', $student->phone ?? '') }}" 
                                       placeholder="e.g., +1234567890">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <textarea class="form-control @error('address') is-invalid @enderror" 
                                  name="address" rows="2" 
                                  placeholder="Enter student's address">{{ old('address', $student->address ?? '') }}</textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    {{-- Avatar Upload Section --}}
                    <div class="mb-4">
                        <label class="form-label">Profile Photo</label>
                        <div class="row align-items-center">
                            <div class="col-md-4 text-center mb-3 mb-md-0">
                                @if(isset($student) && $student->avatar)
                                    <div class="position-relative d-inline-block">
                                        <img src="{{ asset('storage/' . $student->avatar) }}" 
                                             alt="{{ $student->name }}" 
                                             class="rounded-circle img-thumbnail" 
                                             style="width: 120px; height: 120px; object-fit: cover;">
                                    </div>
                                @else
                                    <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center" 
                                         style="width: 120px; height: 120px;">
                                        <i class="align-middle" data-feather="user" style="width: 48px; height: 48px;"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <input type="file" class="form-control @error('avatar') is-invalid @enderror" 
                                           name="avatar" id="avatar" accept="image/*">
                                    @error('avatar')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">
                                        Allowed formats: JPEG, PNG, JPG, GIF (Max: 2MB)
                                    </small>
                                </div>
                                @if(isset($student) && $student->avatar)
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="remove_avatar" id="remove_avatar" value="1">
                                        <label class="form-check-label text-danger" for="remove_avatar">
                                            Remove current photo
                                        </label>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    @if(!isset($student))
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Password <span class="text-danger">*</span></label>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                           name="password" placeholder="Enter password" required>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Confirm Password <span class="text-danger">*</span></label>
                                    <input type="password" class="form-control" 
                                           name="password_confirmation" placeholder="Confirm password" required>
                                </div>
                            </div>
                        </div>
                        <small class="text-muted">Password must be at least 8 characters long</small>
                    @else
                        <div class="alert alert-info">
                            <i class="align-middle me-2" data-feather="info"></i>
                            Leave password fields blank to keep the current password.
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">New Password</label>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                           name="password" placeholder="Enter new password">
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Confirm New Password</label>
                                    <input type="password" class="form-control" 
                                           name="password_confirmation" placeholder="Confirm new password">
                                </div>
                            </div>
                        </div>
                    @endif
                    
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">
                            {{ isset($student) ? 'Update Student' : 'Create Student' }}
                        </button>
                        <a href="{{ route('admin.students.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Preview image before upload
    document.getElementById('avatar').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                // Create or update preview
                let preview = document.querySelector('.avatar-preview');
                if (!preview) {
                    const previewContainer = document.querySelector('.col-md-4.text-center');
                    preview = document.createElement('img');
                    preview.className = 'rounded-circle img-thumbnail avatar-preview';
                    preview.style.width = '120px';
                    preview.style.height = '120px';
                    preview.style.objectFit = 'cover';
                    previewContainer.innerHTML = '';
                    previewContainer.appendChild(preview);
                }
                preview.src = e.target.result;
            }
            reader.readAsDataURL(file);
        }
    });
</script>
@endpush