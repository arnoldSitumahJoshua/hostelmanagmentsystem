@extends('layouts.app')

@section('title', $notification->title . ' - Hostel Management System')

@section('content')
<div class="mb-3">
    <h1 class="h3 d-inline align-middle">Notification Details</h1>
    <div class="float-end">
        <a href="{{ route('student.notifications.index') }}" class="btn btn-secondary">
            <i class="align-middle" data-feather="arrow-left"></i> Back to Notifications
        </a>
    </div>
</div>

<div class="row">
    <div class="col-12 col-lg-8 mx-auto">
        <div class="card">
            <div class="card-header bg-{{ $notification->type }} text-white">
                <div class="d-flex align-items-center">
                    @if($notification->type == 'info')
                        <i class="align-middle me-2" data-feather="info" style="width: 24px; height: 24px;"></i>
                    @elseif($notification->type == 'success')
                        <i class="align-middle me-2" data-feather="check-circle" style="width: 24px; height: 24px;"></i>
                    @elseif($notification->type == 'warning')
                        <i class="align-middle me-2" data-feather="alert-triangle" style="width: 24px; height: 24px;"></i>
                    @elseif($notification->type == 'danger')
                        <i class="align-middle me-2" data-feather="alert-circle" style="width: 24px; height: 24px;"></i>
                    @endif
                    <h4 class="mb-0 text-white flex-grow-1">{{ $notification->title }}</h4>
                    <small>{{ $notification->created_at->format('d M Y, h:i A') }}</small>
                </div>
            </div>
            <div class="card-body">
                <div class="mb-4">
                    <h6 class="fw-bold">Message:</h6>
                    <div class="p-4 bg-light rounded">
                        {{ $notification->message }}
                    </div>
                </div>
                
                <hr>
                
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="fw-bold">Type:</h6>
                        @if($notification->type == 'info')
                            <span class="badge bg-info">Info</span>
                        @elseif($notification->type == 'success')
                            <span class="badge bg-success">Success</span>
                        @elseif($notification->type == 'warning')
                            <span class="badge bg-warning">Warning</span>
                        @elseif($notification->type == 'danger')
                            <span class="badge bg-danger">Urgent</span>
                        @endif
                    </div>
                    
                    <div class="col-md-6">
                        <h6 class="fw-bold">Received:</h6>
                        <p>{{ $notification->created_at->format('d M Y, h:i A') }}</p>
                    </div>
                </div>
                
                @if($notification->expires_at)
                <div class="row mt-3">
                    <div class="col-12">
                        <h6 class="fw-bold">Expires:</h6>
                        <p>{{ $notification->expires_at->format('d M Y, h:i A') }}</p>
                    </div>
                </div>
                @endif
                
                @if($notification->creator)
                <div class="row mt-3">
                    <div class="col-12">
                        <h6 class="fw-bold">Sent By:</h6>
                        <p>{{ $notification->creator->name }}</p>
                    </div>
                </div>
                @endif
            </div>
            <div class="card-footer">
                <div class="d-flex justify-content-between">
                    <div>
                        @if(isset($prevNotification) && $prevNotification)
                            <a href="{{ route('student.notifications.show', $prevNotification->id) }}" class="btn btn-outline-primary">
                                <i class="align-middle me-1" data-feather="arrow-left"></i> Previous
                            </a>
                        @endif
                    </div>
                    <div>
                        @if(isset($nextNotification) && $nextNotification)
                            <a href="{{ route('student.notifications.show', $nextNotification->id) }}" class="btn btn-outline-primary">
                                Next <i class="align-middle ms-1" data-feather="arrow-right"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection