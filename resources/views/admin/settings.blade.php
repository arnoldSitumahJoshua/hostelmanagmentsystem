@extends('layouts.app')

@section('title', 'System Settings - Hostel Management System')

@section('content')
<div class="mb-3">
    <h1 class="h3 d-inline align-middle">System Settings</h1>
    <div class="float-end">
        <div class="btn-group">
            <button type="button" class="btn btn-success dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="align-middle me-1" data-feather="download"></i> Export/Import
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li>
                    <a class="dropdown-item" href="{{ route('admin.settings.export') }}">
                        <i class="align-middle me-2" data-feather="download"></i> Export Settings
                    </a>
                </li>
                <li>
                    <button type="button" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#importModal">
                        <i class="align-middle me-2" data-feather="upload"></i> Import Settings
                    </button>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item" href="{{ route('admin.settings.clear-cache') }}" 
                       onclick="return confirm('Are you sure you want to clear all system caches?')">
                        <i class="align-middle me-2" data-feather="trash-2"></i> Clear Cache
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="{{ route('admin.settings.run-migrations') }}" 
                       onclick="return confirm('Are you sure you want to run database migrations? Make sure you have a backup!')">
                        <i class="align-middle me-2" data-feather="database"></i> Run Migrations
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible" role="alert">
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        <div class="alert-message">
            <i class="align-middle me-2" data-feather="check-circle"></i>
            {{ session('success') }}
        </div>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible" role="alert">
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        <div class="alert-message">
            <i class="align-middle me-2" data-feather="alert-circle"></i>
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

<!-- Settings Form -->
<form action="{{ route('admin.settings.update') }}" method="POST" id="settingsForm">
    @csrf
    @method('PUT')
    
    <div class="row">
        <!-- Left Column -->
        <div class="col-12 col-lg-6">
            <!-- Room Configuration Card -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Room Configuration</h5>
                    <h6 class="card-subtitle text-muted">Configure default room settings</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Default Room Capacity</label>
                        <select class="form-select @error('default_room_capacity') is-invalid @enderror" 
                                name="default_room_capacity" required>
                            <option value="2" {{ $settings['default_room_capacity'] == 2 ? 'selected' : '' }}>2 persons</option>
                            <option value="3" {{ $settings['default_room_capacity'] == 3 ? 'selected' : '' }}>3 persons</option>
                            <option value="4" {{ $settings['default_room_capacity'] == 4 ? 'selected' : '' }}>4 persons</option>
                            <option value="5" {{ $settings['default_room_capacity'] == 5 ? 'selected' : '' }}>5 persons</option>
                            <option value="6" {{ $settings['default_room_capacity'] == 6 ? 'selected' : '' }}>6 persons</option>
                            <option value="8" {{ $settings['default_room_capacity'] == 8 ? 'selected' : '' }}>8 persons</option>
                        </select>
                        @error('default_room_capacity')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">This will be the default capacity for new rooms created</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Default Block for New Rooms</label>
                        <select class="form-select @error('default_block_id') is-invalid @enderror" 
                                name="default_block_id">
                            <option value="">Select Default Block (Optional)</option>
                            @foreach($blocks ?? [] as $block)
                                <option value="{{ $block->id }}" {{ ($settings['default_block_id'] ?? '') == $block->id ? 'selected' : '' }}>
                                    {{ $block->name }} ({{ $block->code }}) - {{ ucfirst($block->gender_type) }}
                                </option>
                            @endforeach
                        </select>
                        @error('default_block_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">New rooms will be assigned to this block by default</small>
                    </div>
                </div>
            </div>

            <!-- Booking Configuration Card -->
            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Booking Configuration</h5>
                    <h6 class="card-subtitle text-muted">Configure booking rules and limits</h6>
                </div>
                <div class="card-body">
                    <!-- Booking Approval Mode -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">Booking Approval Mode</label>
                        <div class="border rounded p-3 bg-light">
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="booking_approval_mode" 
                                       id="modeAutomatic" value="automatic" 
                                       {{ ($settings['booking_approval_mode'] ?? 'automatic') == 'automatic' ? 'checked' : '' }} required>
                                <label class="form-check-label fw-bold" for="modeAutomatic">
                                    <i class="align-middle me-1 text-success" data-feather="check-circle"></i>
                                    Automatic Booking (Instant Confirmation)
                                </label>
                                <small class="d-block text-muted ms-4">Students book a room and it is immediately confirmed. No admin approval needed.</small>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="booking_approval_mode" 
                                       id="modeApproval" value="approval" 
                                       {{ ($settings['booking_approval_mode'] ?? '') == 'approval' ? 'checked' : '' }}>
                                <label class="form-check-label fw-bold" for="modeApproval">
                                    <i class="align-middle me-1 text-warning" data-feather="clock"></i>
                                    Approval Required (Admin Must Approve)
                                </label>
                                <small class="d-block text-muted ms-4">Students submit booking requests that become 'pending'. Admin must approve or reject.</small>
                            </div>
                        </div>
                        @error('booking_approval_mode')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                        
                        @if(($settings['booking_approval_mode'] ?? 'automatic') == 'approval')
                            <div class="alert alert-warning mt-2 mb-0 py-2">
                                <i class="align-middle me-1" data-feather="alert-triangle"></i>
                                <strong>{{ $pendingBookings }} pending bookings</strong> waiting for your approval.
                                <a href="{{ route('admin.bookings.index', ['status' => 'pending']) }}" class="alert-link">Review now</a>
                            </div>
                        @endif
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Maximum Booking Duration (Days)</label>
                                <input type="number" class="form-control @error('max_booking_days') is-invalid @enderror" 
                                       name="max_booking_days" value="{{ $settings['max_booking_days'] ?? 365 }}" 
                                       min="1" max="365" required>
                                @error('max_booking_days')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Maximum days a student can book in advance</small>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Minimum Booking Duration (Days)</label>
                                <input type="number" class="form-control @error('min_booking_days') is-invalid @enderror" 
                                       name="min_booking_days" value="{{ $settings['min_booking_days'] ?? 30 }}" 
                                       min="1" max="30" required>
                                @error('min_booking_days')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Minimum days a student must book for</small>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Max Bookings Per Student</label>
                                <input type="number" class="form-control @error('max_bookings_per_student') is-invalid @enderror" 
                                       name="max_bookings_per_student" value="{{ $settings['max_bookings_per_student'] ?? 1 }}" 
                                       min="1" max="10" required>
                                @error('max_bookings_per_student')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Maximum active bookings allowed per student</small>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Auto-cancel Unconfirmed (Hours)</label>
                                <input type="number" class="form-control @error('auto_cancel_unconfirmed') is-invalid @enderror" 
                                       name="auto_cancel_unconfirmed" value="{{ $settings['auto_cancel_unconfirmed'] ?? 48 }}" 
                                       min="0" max="168" required>
                                @error('auto_cancel_unconfirmed')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Auto-cancel pending bookings after X hours (0 = disable)</small>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="enable_waitlist" 
                                   id="enable_waitlist" value="1" {{ ($settings['enable_waitlist'] ?? false) ? 'checked' : '' }}>
                            <label class="form-check-label" for="enable_waitlist">
                                <strong>Enable Waitlist</strong>
                            </label>
                            <small class="d-block text-muted">Students can join waitlist when rooms are full</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Student Registration Card -->
            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Student Registration</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="allow_student_registration" 
                                   id="allow_student_registration" value="1" {{ ($settings['allow_student_registration'] ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="allow_student_registration">
                                <strong>Allow New Student Registrations</strong>
                            </label>
                            <small class="d-block text-muted">When disabled, only admins can create student accounts</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div class="col-12 col-lg-6">
            <!-- System Information Card -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">System Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <th>Total Rooms:</th>
                                    <td><span class="badge bg-info">{{ $totalRooms }}</span></td>
                                </tr>
                                <tr>
                                    <th>Total Students:</th>
                                    <td><span class="badge bg-success">{{ $totalStudents }}</span></td>
                                </tr>
                                <tr>
                                    <th>Total Bookings:</th>
                                    <td><span class="badge bg-primary">{{ $totalBookings }}</span></td>
                                </tr>
                                <tr>
                                    <th>Total Blocks:</th>
                                    <td><span class="badge bg-secondary">{{ $totalBlocks ?? 0 }}</span></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <th>Full Rooms:</th>
                                    <td><span class="badge bg-danger">{{ $fullRooms }}</span></td>
                                </tr>
                                <tr>
                                    <th>Available Beds:</th>
                                    <td><span class="badge bg-success">{{ $availableBeds }}</span></td>
                                </tr>
                                <tr>
                                    <th>Pending Bookings:</th>
                                    <td><span class="badge bg-warning">{{ $pendingBookings }}</span></td>
                                </tr>
                                <tr>
                                    <th>Active Blocks:</th>
                                    <td><span class="badge bg-success">{{ $activeBlocks ?? 0 }}</span></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <th>Laravel Version:</th>
                                    <td><code>{{ $systemInfo['laravel_version'] ?? '12.x' }}</code></td>
                                </tr>
                                <tr>
                                    <th>PHP Version:</th>
                                    <td><code>{{ $systemInfo['php_version'] ?? phpversion() }}</code></td>
                                </tr>
                                <tr>
                                    <th>Environment:</th>
                                    <td><span class="badge bg-{{ app()->environment() == 'production' ? 'danger' : 'info' }}">
                                        {{ app()->environment() }}
                                    </span></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <th>Debug Mode:</th>
                                    <td>
                                        @if(config('app.debug'))
                                            <span class="badge bg-danger">ON</span>
                                        @else
                                            <span class="badge bg-success">OFF</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Cache Driver:</th>
                                    <td><code>{{ config('cache.default') }}</code></td>
                                </tr>
                                <tr>
                                    <th>System Version:</th>
                                    <td><code>2.0.0</code></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Notification Settings Card -->
            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Notification Settings</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="enable_email_notifications" 
                                           id="enable_email_notifications" value="1" {{ ($settings['enable_email_notifications'] ?? true) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="enable_email_notifications">
                                        <i class="align-middle me-1" data-feather="mail"></i> Email Notifications
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="enable_sms_notifications" 
                                           id="enable_sms_notifications" value="1" {{ ($settings['enable_sms_notifications'] ?? false) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="enable_sms_notifications">
                                        <i class="align-middle me-1" data-feather="message-square"></i> SMS Notifications
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Session & Security Card -->
            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Session & Security</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Session Timeout (Minutes)</label>
                                <input type="number" class="form-control @error('session_timeout') is-invalid @enderror" 
                                       name="session_timeout" value="{{ $settings['session_timeout'] ?? 120 }}" 
                                       min="5" max="480" required>
                                @error('session_timeout')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Maintenance Mode</label>
                                <div>
                                    <button type="button" class="btn btn-{{ ($settings['maintenance_mode'] ?? false) ? 'warning' : 'secondary' }}" 
                                            data-bs-toggle="modal" data-bs-target="#maintenanceModal">
                                        <i class="align-middle me-1" data-feather="power"></i>
                                        {{ ($settings['maintenance_mode'] ?? false) ? 'Disable' : 'Enable' }} Maintenance
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Format Settings Card -->
            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Display Format</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Currency</label>
                                <select class="form-select @error('system_currency') is-invalid @enderror" 
                                        name="system_currency" required>
                                    <option value="KES" {{ ($settings['system_currency'] ?? 'KES') == 'KES' ? 'selected' : '' }}>KES (Kenyan Shilling)</option>
                                    <option value="USD" {{ ($settings['system_currency'] ?? '') == 'USD' ? 'selected' : '' }}>USD (US Dollar)</option>
                                    <option value="EUR" {{ ($settings['system_currency'] ?? '') == 'EUR' ? 'selected' : '' }}>EUR (Euro)</option>
                                    <option value="GBP" {{ ($settings['system_currency'] ?? '') == 'GBP' ? 'selected' : '' }}>GBP (British Pound)</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Date Format</label>
                                <select class="form-select @error('date_format') is-invalid @enderror" 
                                        name="date_format" required>
                                    <option value="d M Y" {{ ($settings['date_format'] ?? 'd M Y') == 'd M Y' ? 'selected' : '' }}>15 Jan 2024</option>
                                    <option value="Y-m-d" {{ ($settings['date_format'] ?? '') == 'Y-m-d' ? 'selected' : '' }}>2024-01-15</option>
                                    <option value="d/m/Y" {{ ($settings['date_format'] ?? '') == 'd/m/Y' ? 'selected' : '' }}>15/01/2024</option>
                                    <option value="m/d/Y" {{ ($settings['date_format'] ?? '') == 'm/d/Y' ? 'selected' : '' }}>01/15/2024</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Time Format</label>
                                <select class="form-select @error('time_format') is-invalid @enderror" 
                                        name="time_format" required>
                                    <option value="h:i A" {{ ($settings['time_format'] ?? 'h:i A') == 'h:i A' ? 'selected' : '' }}>02:30 PM</option>
                                    <option value="H:i" {{ ($settings['time_format'] ?? '') == 'H:i' ? 'selected' : '' }}>14:30</option>
                                    <option value="h:i a" {{ ($settings['time_format'] ?? '') == 'h:i a' ? 'selected' : '' }}>02:30 pm</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Save Button -->
    <div class="row mt-3">
        <div class="col-12">
            <div class="card">
                <div class="card-body text-end">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="align-middle me-2" data-feather="save"></i>
                        Save All Settings
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Important Notes & Documentation -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">System Documentation & Important Notes</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6><i class="align-middle me-2 text-primary" data-feather="home"></i> Room Management</h6>
                                <ul class="small mb-0">
                                    <li>Changing default capacity only affects new rooms</li>
                                    <li>Rooms become FULL when current_occupants = capacity</li>
                                    <li>Full rooms are automatically disabled for booking</li>
                                    <li>Students cannot see or book full rooms</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6><i class="align-middle me-2 text-warning" data-feather="book"></i> Booking Modes</h6>
                                <ul class="small mb-0">
                                    <li><strong>Automatic:</strong> Instant confirmation</li>
                                    <li><strong>Approval:</strong> Requires admin review</li>
                                    <li>Pending bookings appear in dashboard</li>
                                    <li>Students can cancel pending bookings</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6><i class="align-middle me-2 text-success" data-feather="users"></i> Gender Rules</h6>
                                <ul class="small mb-0">
                                    <li>Male students see Male & Mixed blocks</li>
                                    <li>Female students see Female & Mixed blocks</li>
                                    <li>Other students see only Mixed blocks</li>
                                    <li>Block gender type can be changed anytime</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="alert alert-info mt-3 mb-0">
                    <i class="align-middle me-2" data-feather="info"></i>
                    <strong>Capacity Logic:</strong> 
                    When a student books a room: <code>current_occupants = current_occupants + 1</code>. 
                    If <code>current_occupants == max_capacity</code>, then <code>room_status = FULL</code>. 
                    Rooms marked as FULL are automatically disabled and removed from the booking list.
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Import Modal -->
<div class="modal fade" id="importModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.settings.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Import Settings</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Settings File (JSON)</label>
                        <input type="file" class="form-control" name="settings_file" accept=".json" required>
                        <small class="text-muted">Upload a JSON file exported from this system</small>
                    </div>
                    <div class="alert alert-warning">
                        <i class="align-middle me-1" data-feather="alert-triangle"></i>
                        <strong>Warning:</strong> This will overwrite all current settings. Make sure you have a backup.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Import Settings</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Maintenance Mode Modal -->
<div class="modal fade" id="maintenanceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.settings.toggle-maintenance') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">{{ ($settings['maintenance_mode'] ?? false) ? 'Disable' : 'Enable' }} Maintenance Mode</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Secret Key (for bypass)</label>
                        <input type="text" class="form-control" name="secret" placeholder="e.g., secret123" required>
                        <small class="text-muted">This secret can be used to access the site during maintenance: <code>/{{ 'secret123' }}</code></small>
                    </div>
                    <div class="alert alert-warning">
                        <i class="align-middle me-1" data-feather="alert-triangle"></i>
                        <strong>Warning:</strong> 
                        @if($settings['maintenance_mode'] ?? false)
                            Disabling maintenance mode will make the site public again.
                        @else
                            Enabling maintenance mode will make the site inaccessible to regular users.
                        @endif
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-{{ ($settings['maintenance_mode'] ?? false) ? 'warning' : 'danger' }}">
                        {{ ($settings['maintenance_mode'] ?? false) ? 'Disable' : 'Enable' }} Maintenance
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Validate min/max booking days
        const minDays = document.querySelector('input[name="min_booking_days"]');
        const maxDays = document.querySelector('input[name="max_booking_days"]');
        
        function validateDays() {
            if (parseInt(minDays.value) > parseInt(maxDays.value)) {
                maxDays.setCustomValidity('Maximum days must be greater than minimum days');
            } else {
                maxDays.setCustomValidity('');
            }
        }
        
        minDays.addEventListener('change', validateDays);
        maxDays.addEventListener('change', validateDays);
        
        // Confirm before form submission for important changes
        const form = document.getElementById('settingsForm');
        form.addEventListener('submit', function(e) {
            const approvalMode = document.querySelector('input[name="booking_approval_mode"]:checked');
            
            if (approvalMode && approvalMode.value === 'approval' && {{ $pendingBookings }} > 0) {
                if (!confirm('You have {{ $pendingBookings }} pending bookings. Changing to approval mode is fine, but remember to review them.')) {
                    e.preventDefault();
                }
            }
        });
    });
</script>
@endpush