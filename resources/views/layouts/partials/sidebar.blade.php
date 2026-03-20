<nav id="sidebar" class="sidebar js-sidebar">
	<div class="sidebar-content js-simplebar">
		<a class="sidebar-brand" href="{{ url('/') }}">
    <span class="align-middle">HostelMS</span>
</a>

		<ul class="sidebar-nav">
			@auth
				@if(auth()->user()->is_admin)
					{{-- Admin Sidebar --}}
					<li class="sidebar-header">Admin Panel</li>

					<li class="sidebar-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
						<a class="sidebar-link" href="{{ route('admin.dashboard') }}">
							<i class="align-middle" data-feather="sliders"></i> 
							<span class="align-middle">Dashboard</span>
						</a>
					</li>

					<li class="sidebar-item {{ request()->routeIs('admin.rooms.*') ? 'active' : '' }}">
						<a class="sidebar-link" href="{{ route('admin.rooms.index') }}">
							<i class="align-middle" data-feather="grid"></i> 
							<span class="align-middle">Room Management</span>
						</a>
					</li>

					<li class="sidebar-item {{ request()->routeIs('admin.blocks.*') ? 'active' : '' }}">
						<a class="sidebar-link" href="{{ route('admin.blocks.index') }}">
							<i class="align-middle" data-feather="layers"></i> 
							<span class="align-middle">Block Management</span>
						</a>
					</li>

					<li class="sidebar-item {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}">
						<a class="sidebar-link" href="{{ route('admin.bookings.index') }}">
							<i class="align-middle" data-feather="book-open"></i> 
							<span class="align-middle">Bookings</span>
						</a>
					</li>

					<li class="sidebar-item {{ request()->routeIs('admin.students.*') ? 'active' : '' }}">
						<a class="sidebar-link" href="{{ route('admin.students.index') }}">
							<i class="align-middle" data-feather="users"></i> 
							<span class="align-middle">Students</span>
						</a>
					</li>

					<li class="sidebar-item {{ request()->routeIs('admin.settings') ? 'active' : '' }}">
						<a class="sidebar-link" href="{{ route('admin.settings') }}">
							<i class="align-middle" data-feather="settings"></i> 
							<span class="align-middle">Settings</span>
						</a>
					</li>

					<li class="sidebar-item {{ request()->routeIs('admin.notifications.*') ? 'active' : '' }}">
						<a class="sidebar-link" href="{{ route('admin.notifications.index') }}">
							<i class="align-middle" data-feather="bell"></i> 
							<span class="align-middle">Notifications</span>
						</a>
					</li>

					<li class="sidebar-header">Plugins & Addons</li>

					{{-- <li class="sidebar-item">
						<a class="sidebar-link" href="{{ route('charts') }}">
							<i class="align-middle" data-feather="bar-chart-2"></i> 
							<span class="align-middle">Charts</span>
						</a>
					</li> --}}
				@else
					{{-- Student Sidebar --}}
					<li class="sidebar-header">Student Panel</li>

					<li class="sidebar-item {{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
						<a class="sidebar-link" href="{{ route('student.dashboard') }}">
							<i class="align-middle" data-feather="sliders"></i> 
							<span class="align-middle">Dashboard</span>
						</a>
					</li>

					<li class="sidebar-item {{ request()->routeIs('student.rooms.available') ? 'active' : '' }}">
						<a class="sidebar-link" href="{{ route('student.rooms.available') }}">
							<i class="align-middle" data-feather="home"></i> 
							<span class="align-middle">Available Rooms</span>
						</a>
					</li>

					<li class="sidebar-item {{ request()->routeIs('student.bookings') ? 'active' : '' }}">
						<a class="sidebar-link" href="{{ route('student.bookings') }}">
							<i class="align-middle" data-feather="book"></i> 
							<span class="align-middle">My Bookings</span>
						</a>
					</li>

					<li class="sidebar-item {{ request()->routeIs('student.profile') ? 'active' : '' }}">
						<a class="sidebar-link" href="{{ route('student.profile') }}">
							<i class="align-middle" data-feather="user"></i> 
							<span class="align-middle">Profile</span>
						</a>
					</li>
					<li class="sidebar-item {{ request()->routeIs('student.notifications.*') ? 'active' : '' }}">
						<a class="sidebar-link" href="{{ route('student.notifications.index') }}">
							<i class="align-middle" data-feather="bell"></i> 
							<span class="align-middle">Notifications</span>
							@if(isset($unreadCount) && $unreadCount > 0)
								<span class="badge bg-danger ms-2">{{ $unreadCount }}</span>
							@endif
						</a>
					</li>
				@endif
			@endauth
		</ul>

		@auth
			@if(auth()->user()->is_admin)
				<div class="sidebar-cta">
					<div class="sidebar-cta-content">
						<strong class="d-inline-block mb-2">System Status</strong>
						<div class="mb-3 text-sm">
							Total Rooms: {{ \App\Models\Room::count() }}<br>
							Total Students: {{ \App\Models\User::where('is_admin', false)->count() }}<br>
							Active Bookings: {{ \App\Models\Booking::where('status', 'confirmed')->count() }}
						</div>
					</div>
				</div>
			@endif
		@endauth
	</div>
</nav>