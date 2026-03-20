@extends('layouts.app')

@section('title', 'Notification Management - Hostel Management System')

@section('content')
<div class="mb-3">
    <h1 class="h3 d-inline align-middle">Notification Management</h1>
    <div class="float-end">
        <button type="button" class="btn btn-danger me-2" id="bulkDeleteBtn" disabled onclick="bulkDelete()">
            <i class="align-middle me-2" data-feather="trash-2"></i> Delete Selected
        </button>
        <a href="{{ route('admin.notifications.create') }}" class="btn btn-primary">
            <i class="align-middle" data-feather="plus"></i> Create Notification
        </a>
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

@if(session('error'))
    <div class="alert alert-danger alert-dismissible" role="alert">
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        <div class="alert-message">
            <i class="align-middle me-2" data-feather="alert-circle"></i>
            {{ session('error') }}
        </div>
    </div>
@endif

{{-- Statistics Cards --}}
<div class="row mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col mt-0">
                        <h5 class="card-title">Total Notifications</h5>
                    </div>
                    <div class="col-auto">
                        <div class="stat text-primary">
                            <i class="align-middle" data-feather="bell"></i>
                        </div>
                    </div>
                </div>
                <h1 class="mt-1 mb-3">{{ $totalNotifications }}</h1>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col mt-0">
                        <h5 class="card-title">Active</h5>
                    </div>
                    <div class="col-auto">
                        <div class="stat text-success">
                            <i class="align-middle" data-feather="check-circle"></i>
                        </div>
                    </div>
                </div>
                <h1 class="mt-1 mb-3">{{ $activeNotifications }}</h1>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col mt-0">
                        <h5 class="card-title">Scheduled</h5>
                    </div>
                    <div class="col-auto">
                        <div class="stat text-warning">
                            <i class="align-middle" data-feather="clock"></i>
                        </div>
                    </div>
                </div>
                <h1 class="mt-1 mb-3">{{ $scheduledNotifications }}</h1>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col mt-0">
                        <h5 class="card-title">Expired</h5>
                    </div>
                    <div class="col-auto">
                        <div class="stat text-danger">
                            <i class="align-middle" data-feather="alert-circle"></i>
                        </div>
                    </div>
                </div>
                <h1 class="mt-1 mb-3">{{ $expiredNotifications }}</h1>
            </div>
        </div>
    </div>
</div>

{{-- Filter Section --}}
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="align-middle me-2" data-feather="filter"></i>
                    Filter Notifications
                </h5>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('admin.notifications.index') }}" class="row g-3" id="filterForm">
                    <div class="col-md-4">
                        <label class="form-label">Search</label>
                        <input type="text" name="search" class="form-control" placeholder="Search by title or message..." value="{{ request('search') }}">
                    </div>
                    
                    <div class="col-md-3">
                        <label class="form-label">Type</label>
                        <select name="type" class="form-select">
                            <option value="">All Types</option>
                            <option value="info" {{ request('type') == 'info' ? 'selected' : '' }}>Info</option>
                            <option value="success" {{ request('type') == 'success' ? 'selected' : '' }}>Success</option>
                            <option value="warning" {{ request('type') == 'warning' ? 'selected' : '' }}>Warning</option>
                            <option value="danger" {{ request('type') == 'danger' ? 'selected' : '' }}>Danger</option>
                        </select>
                    </div>
                    
                    <div class="col-md-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="all">All</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                    
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="align-middle me-2" data-feather="filter"></i> Apply
                        </button>
                    </div>
                    <div class="col-md-12">
                        <a href="{{ route('admin.notifications.index') }}" class="btn btn-secondary btn-sm">
                            <i class="align-middle me-2" data-feather="x-circle"></i> Clear Filters
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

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
                    <button type="button" class="btn btn-sm btn-danger me-2" id="bulkDeleteBtn2" disabled onclick="bulkDelete()">
                        <i class="align-middle me-1" data-feather="trash-2"></i> Delete Selected
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Notifications Table --}}
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">All Notifications</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th width="50">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="selectAllHeader" onclick="toggleSelectAll()">
                                    </div>
                                </th>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Type</th>
                                <th>Audience</th>
                                <th>Status</th>
                                <th>Schedule</th>
                                <th>Created By</th>
                                <th>Created At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($notifications as $notification)
                            <tr>
                                <td>
                                    <div class="form-check">
                                        <input class="form-check-input notification-checkbox" type="checkbox" 
                                               name="notification_ids[]" value="{{ $notification->id }}"
                                               onchange="updateSelectedCount()">
                                    </div>
                                </td>
                                <td>#{{ $notification->id }}</td>
                                <td>
                                    <strong>{{ $notification->title }}</strong>
                                    <br>
                                    <small class="text-muted">{{ Str::limit($notification->message, 50) }}</small>
                                </td>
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
                                <td>
                                    @if($notification->target_audience == 'all')
                                        <span class="badge bg-primary">Everyone</span>
                                    @elseif($notification->target_audience == 'students')
                                        <span class="badge bg-info">Students Only</span>
                                    @elseif($notification->target_audience == 'staff')
                                        <span class="badge bg-success">Staff Only</span>
                                    @else
                                        <span class="badge bg-secondary">Specific ({{ $notification->users->count() }})</span>
                                    @endif
                                </td>
                                <td>
                                    @if($notification->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    @if($notification->scheduled_at && $notification->scheduled_at > now())
                                        <span class="badge bg-warning">
                                            <i class="align-middle" data-feather="clock"></i>
                                            {{ $notification->scheduled_at->format('d M Y') }}
                                        </span>
                                    @elseif($notification->scheduled_at)
                                        <span class="badge bg-success">Published</span>
                                    @else
                                        <span class="badge bg-secondary">Immediate</span>
                                    @endif
                                </td>
                                <td>{{ $notification->creator->name }}</td>
                                <td>{{ $notification->created_at->format('d M Y') }}</td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('admin.notifications.show', $notification->id) }}" class="btn btn-info" title="View">
                                            <i class="align-middle" data-feather="eye"></i>
                                        </a>
                                        <a href="{{ route('admin.notifications.edit', $notification->id) }}" class="btn btn-primary" title="Edit">
                                            <i class="align-middle" data-feather="edit-2"></i>
                                        </a>
                                        <a href="{{ route('admin.notifications.toggle-status', $notification->id) }}" class="btn btn-warning" title="Toggle Status">
                                            <i class="align-middle" data-feather="power"></i>
                                        </a>
                                        <form action="{{ route('admin.notifications.destroy', $notification->id) }}" method="POST" style="display: inline;" 
                                              onsubmit="return confirm('Are you sure you want to delete this notification?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger" title="Delete">
                                                <i class="align-middle" data-feather="trash-2"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="10" class="text-center py-4">
                                    <i class="align-middle mb-2" data-feather="bell-off" style="width: 48px; height: 48px;"></i>
                                    <p class="mb-0">No notifications found</p>
                                    <p class="text-muted">Click "Create Notification" to send your first notification</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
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
        const selectAllHeader = document.getElementById('selectAllHeader');
        const selectAll = document.getElementById('selectAll');
        
        const shouldSelect = selectAllHeader ? selectAllHeader.checked : selectAll.checked;
        
        checkboxes.forEach(checkbox => {
            checkbox.checked = shouldSelect;
            if (shouldSelect) {
                selectedNotifications.add(checkbox.value);
            } else {
                selectedNotifications.delete(checkbox.value);
            }
        });
        
        if (selectAllHeader) selectAllHeader.checked = shouldSelect;
        if (selectAll) selectAll.checked = shouldSelect;
        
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
        document.getElementById('bulkDeleteBtn2').disabled = !hasSelection;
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
                form.action = '{{ route("admin.notifications.bulk-delete") }}';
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