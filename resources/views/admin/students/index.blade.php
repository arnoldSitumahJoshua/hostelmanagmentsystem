@extends('layouts.app')

@section('title', 'Manage Students - Hostel Management System')

@section('content')
<div class="mb-3">
    <h1 class="h3 d-inline align-middle">Manage Students</h1>
    <a href="{{ route('admin.students.create') }}" class="btn btn-primary float-end">
        <i class="align-middle" data-feather="plus"></i> Add New Student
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

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">All Students</h5>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('admin.students.index') }}" class="row mb-3">
                    <div class="col-md-10">
                        <input type="text" name="search" class="form-control" placeholder="Search by name, email or registration number..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">Search</button>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Photo</th>
                                <th>Registration #</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Bookings</th>
                                <th>Joined</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($students as $student)
                            <tr>
                                <td>
                                    @if($student->avatar)
                                        <img src="{{ asset('storage/' . $student->avatar) }}" 
                                             alt="{{ $student->name }}" 
                                             class="rounded-circle" 
                                             style="width: 40px; height: 40px; object-fit: cover;">
                                    @else
                                        <div class="bg-secondary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" 
                                             style="width: 40px; height: 40px;">
                                            <i class="align-middle" data-feather="user" style="width: 20px; height: 20px;"></i>
                                        </div>
                                    @endif
                                </td>
                                <td><strong>{{ $student->registration_number }}</strong></td>
                                <td>{{ $student->name }}</td>
                                <td>{{ $student->email }}</td>
                                <td>{{ $student->phone ?? 'N/A' }}</td>
                                <td>
                                    <span class="badge bg-info">{{ $student->bookings->count() }}</span>
                                </td>
                                <td>{{ $student->created_at->format('d M Y') }}</td>
                                <td>
                                    <a href="{{ route('admin.students.show', $student->id) }}" class="btn btn-sm btn-info">
                                        <i class="align-middle" data-feather="eye"></i>
                                    </a>
                                    <a href="{{ route('admin.students.edit', $student->id) }}" class="btn btn-sm btn-primary">
                                        <i class="align-middle" data-feather="edit-2"></i>
                                    </a>
                                    <form action="{{ route('admin.students.destroy', $student->id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this student?')">
                                            <i class="align-middle" data-feather="trash-2"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <i class="align-middle mb-2" data-feather="users" style="width: 48px; height: 48px;"></i>
                                    <p class="mb-0">No students found</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-3">
                    {{ $students->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection