@extends('layouts.app')

@section('title', 'Notifications - Hostel Management System')

@section('content')
<div class="mb-3">
    <h1 class="h3 d-inline align-middle">Notifications</h1>
    <div class="float-end">
        <a href="{{ route('student.notifications.mark-all-read') }}" 
           class="btn btn-outline-primary me-2"
           onclick="return confirm('Mark all notifications as read?')">
            <i class="align-middle me-2" data-feather="check-circle"></i> Mark All as Read
        </a>
        <div class="btn-group">
            <a href="{{ route('student.notifications.index') }}" class="btn btn-primary">All</a>
            <a href="{{ route('student.notifications.index', ['filter' => 'unread']) }}" class="btn btn-outline-primary">Unread</a>
            <a href="{{ route('student.notifications.index', ['filter' => 'read']) }}" class="btn btn-outline-primary">Read</a>
        </div>
    </div>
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

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    @if(request('filter') == 'unread')
                        Unread Notifications
                    @elseif(request('filter') == 'read')
                        Read Notifications
                    @else
                        All Notifications
                    @endif
                </h5>
            </div>
            <div class="card-body">
                @forelse($notifications as $notification)
                    <div class="card mb-3 {{ $notification->users()->where('user_id', auth()->id())->wherePivot('is_read', true)->exists() ? 'bg-light' : 'border-primary' }}">
                        <div class="card-body">
                            <div class="d-flex">
                                <div class="me-3">
                                    @if($notification->type == 'info')
                                        <div class="bg-info rounded-circle p-2">
                                            <i class="align-middle text-white" data-feather="info"></i>
                                        </div>
                                    @elseif($notification->type == 'success')
                                        <div class="bg-success rounded-circle p-2">
                                            <i class="align-middle text-white" data-feather="check-circle"></i>
                                        </div>
                                    @elseif($notification->type == 'warning')
                                        <div class="bg-warning rounded-circle p-2">
                                            <i class="align-middle text-white" data-feather="alert-triangle"></i>
                                        </div>
                                    @elseif($notification->type == 'danger')
                                        <div class="bg-danger rounded-circle p-2">
                                            <i class="align-middle text-white" data-feather="alert-circle"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h5 class="card-title mb-1">
                                                <a href="{{ route('student.notifications.show', $notification->id) }}" class="text-decoration-none">
                                                    {{ $notification->title }}
                                                </a>
                                            </h5>
                                            <p class="card-text text-muted small mb-2">
                                                {{ $notification->schedule_info }}
                                            </p>
                                        </div>
                                        <div>
                                            @if(!$notification->users()->where('user_id', auth()->id())->wherePivot('is_read', true)->exists())
                                                <span class="badge bg-primary">New</span>
                                            @endif
                                        </div>
                                    </div>
                                    <p class="card-text">{{ Str::limit($notification->message, 200) }}</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            {!! $notification->type_badge !!}
                                        </div>
                                        <div>
                                            <a href="{{ route('student.notifications.show', $notification->id) }}" class="btn btn-sm btn-primary">
                                                Read More
                                            </a>
                                            @if(!$notification->users()->where('user_id', auth()->id())->wherePivot('is_read', true)->exists())
                                                <a href="{{ route('student.notifications.mark-read', $notification->id) }}" 
                                                   class="btn btn-sm btn-outline-secondary">
                                                    Mark as Read
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5">
                        <i class="align-middle mb-3" data-feather="bell-off" style="width: 64px; height: 64px; color: #ccc;"></i>
                        <h5>No Notifications</h5>
                        <p class="text-muted">You don't have any notifications at the moment.</p>
                    </div>
                @endforelse

                <div class="mt-3">
                    {{ $notifications->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection