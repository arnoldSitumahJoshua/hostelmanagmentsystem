@extends('layouts.app')

@section('title', 'Block Management - Hostel Management System')

@section('content')
<div class="mb-3">
    <h1 class="h3 d-inline align-middle">Block Management</h1>
    <a href="{{ route('admin.blocks.create') }}" class="btn btn-primary float-end">
        <i class="align-middle" data-feather="plus"></i> Add New Block
    </a>
</div>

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

{{-- Filter Section --}}
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Filter Blocks</h5>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('admin.blocks.index') }}" class="row g-3">
                    <div class="col-md-5">
                        <label class="form-label">Search</label>
                        <input type="text" name="search" class="form-control" placeholder="Search by name, code or location..." value="{{ request('search') }}">
                    </div>
                    
                    <div class="col-md-4">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            <option value="maintenance" {{ request('status') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                        </select>
                    </div>
                    
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="align-middle me-2" data-feather="filter"></i> Apply
                        </button>
                        <a href="{{ route('admin.blocks.index') }}" class="btn btn-secondary">
                            <i class="align-middle me-2" data-feather="x-circle"></i> Clear
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">All Blocks</h5>
                <h6 class="card-subtitle text-muted">Manage hostel blocks/buildings</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Code</th>
                                <th>Name</th>
                                <th>Gender</th>
                                <th>Location</th>
                                <th>Floors</th>
                                <th>Rooms</th>
                                <th>Capacity</th>
                                <th>Occupied</th>
                                <th>Available</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($blocks as $block)
                            <tr>
                                <td><strong>{{ $block->code }}</strong></td>
                                <td>{{ $block->name }}</td>
                                <td>
                                    @if($block->gender_type == 'male')
                                        <span class="badge bg-info">Male Only</span>
                                    @elseif($block->gender_type == 'female')
                                        <span class="badge bg-success">Female Only</span>
                                    @else
                                        <span class="badge bg-secondary">Mixed</span>
                                    @endif
                                </td>
                                <td>{{ $block->location ?? 'N/A' }}</td>
                                <td>{{ $block->total_floors }}</td>
                                <td>
                                    <span class="badge bg-info">{{ $block->rooms_count }}</span>
                                </td>
                                <td>{{ $block->total_capacity }}</td>
                                <td>{{ $block->current_occupants }}</td>
                                <td>
                                    <span class="badge {{ $block->available_beds > 0 ? 'bg-success' : 'bg-danger' }}">
                                        {{ $block->available_beds }}
                                    </span>
                                </td>
                                <td>
                                    @if($block->status == 'active')
                                        <span class="badge bg-success">Active</span>
                                    @elseif($block->status == 'inactive')
                                        <span class="badge bg-secondary">Inactive</span>
                                    @elseif($block->status == 'maintenance')
                                        <span class="badge bg-warning">Maintenance</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.blocks.show', $block->id) }}" class="btn btn-sm btn-info">
                                        <i class="align-middle" data-feather="eye"></i>
                                    </a>
                                    <a href="{{ route('admin.blocks.edit', $block->id) }}" class="btn btn-sm btn-primary">
                                        <i class="align-middle" data-feather="edit-2"></i>
                                    </a>
                                    <form action="{{ route('admin.blocks.destroy', $block->id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" 
                                                onclick="return confirm('Are you sure you want to delete this block? This will fail if there are rooms in this block.')">
                                            <i class="align-middle" data-feather="trash-2"></i>
                                        </button>
                                    </form>
                                    <button type="button" class="btn btn-sm btn-warning" 
                                            onclick="updateStatus({{ $block->id }}, '{{ $block->status }}')">
                                        <i class="align-middle" data-feather="refresh-cw"></i>
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="10" class="text-center py-4">
                                    <i class="align-middle mb-2" data-feather="grid" style="width: 48px; height: 48px;"></i>
                                    <p class="mb-0">No blocks found</p>
                                    <p class="text-muted">Click "Add New Block" to create your first block</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-3">
                    {{ $blocks->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Status Update Modal --}}
<div class="modal fade" id="statusModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="statusForm" method="POST">
                @csrf
                @method('PATCH')
                <div class="modal-header">
                    <h5 class="modal-title">Update Block Status</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                            <option value="maintenance">Maintenance</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Status</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function updateStatus(blockId, currentStatus) {
        const modal = new bootstrap.Modal(document.getElementById('statusModal'));
        const form = document.getElementById('statusForm');
        form.action = `/admin/blocks/${blockId}/status`;
        form.querySelector('select[name="status"]').value = currentStatus;
        modal.show();
    }
</script>
@endpush