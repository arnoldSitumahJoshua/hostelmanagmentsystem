@extends('layouts.app')

@section('title', 'My Notifications - Hostel Management System')

@section('content')
<div class="mb-3">
    <h1 class="h3 d-inline align-middle">My Notifications</h1>
    <div class="float-end">
        <button type="button" class="btn btn-danger me-2" id="bulkDeleteBtn" disabled onclick="bulkDelete()">
            <i class="align-middle me-2" data-feather="trash-2"></i> Delete Selected
        </button>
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

{{-- Bulk Actions Bar --}}
<div class="row mb-3">
    <div class="col-12">
        <div class="card bg-light">
            <div class="card-body py-2">
                <div class="d-flex align-items-center">
                    <div class="form-check me-3">
                        <input class="form-check-input" type="checkbox" id="selectAll" onclick="toggleSelectAll()">
                        <label class="form-check-label" for="selectAll">Select All</label>
                    </div>
                    <span id="selectedCount" class="text-muted me-3">0 selected</span>
                </div>
            </div>
        </div>
    </div>
</div>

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
                    @php
                        $isRead = $notification->users()->where('user_id', auth()->id())->wherePivot('is_read', true)->exists();
                    @endphp
                    <div class="card mb-3 {{ $isRead ? 'bg-light' : 'border-primary' }}">
                        <div class="card-body">
                            <div class="d-flex">
                                <div class="me-3">
                                    <div class="form-check mt-2">
                                        <input class="form-check-input notification-checkbox" type="checkbox" 
                                               value="{{ $notification->id }}" onchange="updateSelectedCount()">
                                    </div>
                                </div>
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
                                                {{ $notification->created_at->diffForHumans() }}
                                            </p>
                                        </div>
                                        <div>
                                            @if(!$isRead)
                                                <span class="badge bg-primary me-2">New</span>
                                            @endif
                                            <form action="{{ route('student.notifications.delete', $notification->id) }}" 
                                                  method="POST" style="display: inline;" 
                                                  onsubmit="return confirm('Delete this notification?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-link text-danger p-0" title="Delete">
                                                    <i class="align-middle" data-feather="x-circle"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                    <p class="card-text">{{ Str::limit($notification->message, 200) }}</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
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
                                        <div>
                                            <a href="{{ route('student.notifications.show', $notification->id) }}" class="btn btn-sm btn-primary">
                                                Read More
                                            </a>
                                            @if(!$isRead)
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

@push('scripts')
<script>
    let selectedNotifications = new Set();

    function toggleSelectAll() {
        const checkboxes = document.querySelectorAll('.notification-checkbox');
        const selectAll = document.getElementById('selectAll');
        
        checkboxes.forEach(checkbox => {
            checkbox.checked = selectAll.checked;
            if (selectAll.checked) {
                selectedNotifications.add(checkbox.value);
            } else {
                selectedNotifications.delete(checkbox.value);
            }
        });
        
        updateSelectedCount();
        updateBulkDeleteButtons();
    }

    function updateSelectedCount() {
        const checkboxes = document.querySelectorAll('.notification-checkbox:checked');
        selectedNotifications.clear();
        
        checkboxes.forEach(checkbox => {
            selectedNotifications.add(checkbox.value);
        });
        
        document.getElementById('selectedCount').textContent = selectedNotifications.size + ' selected';
        updateBulkDeleteButtons();
    }

    function updateBulkDeleteButtons() {
        const hasSelection = selectedNotifications.size > 0;
        document.getElementById('bulkDeleteBtn').disabled = !hasSelection;
    }

    function bulkDelete() {
        if (selectedNotifications.size === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'No Selection',
                text: 'Please select notifications to delete.'
            });
            return;
        }

        Swal.fire({
            icon: 'warning',
            title: 'Confirm Bulk Delete',
            html: `Are you sure you want to delete <strong>${selectedNotifications.size}</strong> notifications?`,
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete them!'
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route("student.notifications.bulk-delete") }}';
                form.innerHTML = '@csrf';
                
                selectedNotifications.forEach(id => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'notification_ids[]';
                    input.value = id;
                    form.appendChild(input);
                });
                
                document.body.appendChild(form);
                form.submit();
            }
        });
    }

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        updateSelectedCount();
    });
</script>
@endpush
@endsection