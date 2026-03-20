@extends('layouts.app')

@section('title', 'Notification Details - Hostel Management System')

@section('content')
<div class="mb-3">
    <h1 class="h3 d-inline align-middle">Notification Details</h1>
    <div class="float-end">
        <a href="{{ route('admin.notifications.index') }}" class="btn btn-secondary">
            <i class="align-middle" data-feather="arrow-left"></i> Back to Notifications
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        {{-- Main Notification Card --}}
        <div class="card">
            <div class="card-header bg-{{ $notification->type }} text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 text-white">
                        <i class="align-middle me-2" data-feather="bell"></i>
                        {{ $notification->title }}
                    </h5>
                    @if($notification->type == 'info')
                        <span class="badge bg-light text-dark">Info</span>
                    @elseif($notification->type == 'success')
                        <span class="badge bg-light text-dark">Success</span>
                    @elseif($notification->type == 'warning')
                        <span class="badge bg-light text-dark">Warning</span>
                    @elseif($notification->type == 'danger')
                        <span class="badge bg-light text-dark">Urgent</span>
                    @endif
                </div>
            </div>
            <div class="card-body">
                <div class="mb-4">
                    <h6 class="fw-bold">Message:</h6>
                    <div class="p-3 bg-light rounded">
                        {{ $notification->message }}
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="fw-bold">Target Audience:</h6>
                        @if($notification->target_audience == 'all')
                            <span class="badge bg-primary">Everyone</span>
                        @elseif($notification->target_audience == 'students')
                            <span class="badge bg-info">Students Only</span>
                        @elseif($notification->target_audience == 'staff')
                            <span class="badge bg-success">Staff Only</span>
                        @else
                            <span class="badge bg-secondary">Specific Users ({{ $notification->users->count() }})</span>
                        @endif
                    </div>
                    
                    <div class="col-md-6">
                        <h6 class="fw-bold">Status:</h6>
                        @if($notification->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-danger">Inactive</span>
                        @endif
                    </div>
                </div>
                
                <hr>
                
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="fw-bold">Schedule:</h6>
                        @if($notification->scheduled_at)
                            <p>
                                <i class="align-middle me-1" data-feather="calendar"></i>
                                {{ $notification->scheduled_at->format('d M Y, h:i A') }}
                                @if($notification->scheduled_at > now())
                                    <span class="badge bg-warning ms-2">Scheduled</span>
                                @endif
                            </p>
                        @else
                            <p class="text-muted">No schedule (sent immediately)</p>
                        @endif
                    </div>
                    
                    <div class="col-md-6">
                        <h6 class="fw-bold">Expires:</h6>
                        @if($notification->expires_at)
                            <p>
                                <i class="align-middle me-1" data-feather="clock"></i>
                                {{ $notification->expires_at->format('d M Y, h:i A') }}
                                @if($notification->expires_at < now())
                                    <span class="badge bg-danger ms-2">Expired</span>
                                @endif
                            </p>
                        @else
                            <p class="text-muted">No expiration</p>
                        @endif
                    </div>
                </div>
                
                <hr>
                
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="fw-bold">Created By:</h6>
                        <p>{{ $notification->creator->name }}</p>
                    </div>
                    
                    <div class="col-md-6">
                        <h6 class="fw-bold">Created At:</h6>
                        <p>{{ $notification->created_at->format('d M Y, h:i A') }}</p>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="fw-bold">Last Updated:</h6>
                        <p>{{ $notification->updated_at->format('d M Y, h:i A') }}</p>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <div class="btn-group">
                    <a href="{{ route('admin.notifications.edit', $notification->id) }}" class="btn btn-primary">
                        <i class="align-middle me-2" data-feather="edit-2"></i> Edit
                    </a>
                    <a href="{{ route('admin.notifications.duplicate', $notification->id) }}" class="btn btn-info">
                        <i class="align-middle me-2" data-feather="copy"></i> Duplicate
                    </a>
                    <a href="{{ route('admin.notifications.toggle-status', $notification->id) }}" class="btn btn-warning">
                        <i class="align-middle me-2" data-feather="power"></i> 
                        {{ $notification->is_active ? 'Deactivate' : 'Activate' }}
                    </a>
                    <a href="{{ route('admin.notifications.send-test', $notification->id) }}" class="btn btn-success">
                        <i class="align-middle me-2" data-feather="send"></i> Send Test
                    </a>
                    <form action="{{ route('admin.notifications.destroy', $notification->id) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this notification?')">
                            <i class="align-middle me-2" data-feather="trash-2"></i> Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        {{-- Specific Users List --}}
        @if($notification->target_audience == 'specific' && $notification->users->count() > 0)
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="align-middle me-2" data-feather="users"></i>
                    Recipients ({{ $notification->users->count() }})
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm table-hover">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Read Status</th>
                                <th>Read At</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($notification->users as $user)
                            <tr>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    @if($user->pivot->is_read)
                                        <span class="badge bg-success">Read</span>
                                    @else
                                        <span class="badge bg-secondary">Unread</span>
                                    @endif
                                </td>
                                <td>
                                    @if($user->pivot->read_at)
                                        {{ $user->pivot->read_at->format('d M Y, h:i A') }}
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif
    </div>
    
    <div class="col-md-4">
        {{-- Statistics Card --}}
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="align-middle me-2" data-feather="bar-chart-2"></i>
                    Statistics
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <h6 class="fw-bold">Total Recipients</h6>
                    <h3>{{ $totalRecipients }}</h3>
                </div>
                
                <div class="mb-3">
                    <h6 class="fw-bold">Read Status</h6>
                    <div class="progress mb-2" style="height: 20px;">
                        <div class="progress-bar bg-success" 
                             role="progressbar" 
                             style="width: {{ $readPercentage }}%;" 
                             aria-valuenow="{{ $readPercentage }}" 
                             aria-valuemin="0" 
                             aria-valuemax="100">
                            {{ $readPercentage }}%
                        </div>
                    </div>
                    <div class="d-flex justify-content-between small">
                        <span>Read: <strong>{{ $readCount }}</strong></span>
                        <span>Unread: <strong>{{ $totalRecipients - $readCount }}</strong></span>
                    </div>
                </div>
                
                <hr>
                
                <div class="mb-3">
                    <h6 class="fw-bold">Quick Stats</h6>
                    <table class="table table-sm table-borderless">
                        <tr>
                            <td>Type:</td>
                            <td>
                                @if($notification->type == 'info')
                                    <span class="badge bg-info">Info</span>
                                @elseif($notification->type == 'success')
                                    <span class="badge bg-success">Success</span>
                                @elseif($notification->type == 'warning')
                                    <span class="badge bg-warning">Warning</span>
                                @elseif($notification->type == 'danger')
                                    <span class="badge bg-danger">Urgent</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td>Days Active:</td>
                            <td>{{ $notification->created_at->diffInDays(now()) }} days</td>
                        </tr>
                    </table>
                </div>
                
                <hr>
                
                <div class="d-grid gap-2">
                    <button type="button" class="btn btn-outline-primary" onclick="window.print()">
                        <i class="align-middle me-2" data-feather="printer"></i> Print Details
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection