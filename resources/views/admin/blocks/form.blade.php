@extends('layouts.app')

@section('title', isset($block) ? 'Edit Block' : 'Create Block' . ' - Hostel Management System')

@section('content')
<div class="mb-3">
    <h1 class="h3 d-inline align-middle">{{ isset($block) ? 'Edit Block' : 'Create New Block' }}</h1>
</div>

<div class="row">
    <div class="col-12 col-lg-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">{{ isset($block) ? 'Edit Block Details' : 'Block Information' }}</h5>
            </div>
            <div class="card-body">
                <form action="{{ isset($block) ? route('admin.blocks.update', $block->id) : route('admin.blocks.store') }}" 
                      method="POST">
                    @csrf
                    @if(isset($block))
                        @method('PUT')
                    @endif
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Block Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                       name="name" value="{{ old('name', $block->name ?? '') }}" 
                                       placeholder="e.g., Albert Block" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Block Code <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('code') is-invalid @enderror" 
                                       name="code" value="{{ old('code', $block->code ?? '') }}" 
                                       placeholder="e.g., A, B, C, MAIN" required>
                                @error('code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Unique code for the block (will be uppercase)</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Total Floors <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('total_floors') is-invalid @enderror" 
                                       name="total_floors" value="{{ old('total_floors', $block->total_floors ?? 1) }}" 
                                       min="1" max="20" required>
                                @error('total_floors')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Rooms Per Floor</label>
                                <input type="number" class="form-control @error('rooms_per_floor') is-invalid @enderror" 
                                       name="rooms_per_floor" value="{{ old('rooms_per_floor', $block->rooms_per_floor ?? '') }}" 
                                       min="1" max="50">
                                @error('rooms_per_floor')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Optional: Typical number of rooms per floor</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Location</label>
                                <input type="text" class="form-control @error('location') is-invalid @enderror" 
                                       name="location" value="{{ old('location', $block->location ?? '') }}" 
                                       placeholder="e.g., North Campus, Near Library">
                                @error('location')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select class="form-select @error('status') is-invalid @enderror" name="status">
                                    <option value="active" {{ old('status', $block->status ?? 'active') == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ old('status', $block->status ?? '') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                    <option value="maintenance" {{ old('status', $block->status ?? '') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Gender Type <span class="text-danger">*</span></label>
                                <select class="form-select @error('gender_type') is-invalid @enderror" name="gender_type" required>
                                    <option value="male" {{ old('gender_type', $block->gender_type ?? '') == 'male' ? 'selected' : '' }}>Male Only</option>
                                    <option value="female" {{ old('gender_type', $block->gender_type ?? '') == 'female' ? 'selected' : '' }}>Female Only</option>
                                    <option value="mixed" {{ old('gender_type', $block->gender_type ?? '') == 'mixed' ? 'selected' : '' }}>Mixed (All Genders)</option>
                                </select>
                                @error('gender_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Determines which gender can book rooms in this block</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Display Order</label>
                        <input type="number" class="form-control @error('order') is-invalid @enderror" 
                               name="order" value="{{ old('order', $block->order ?? 0) }}" 
                               min="0">
                        @error('order')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Lower numbers appear first</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  name="description" rows="4" 
                                  placeholder="Enter block description, facilities, etc.">{{ old('description', $block->description ?? '') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">
                            {{ isset($block) ? 'Update Block' : 'Create Block' }}
                        </button>
                        <a href="{{ route('admin.blocks.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection