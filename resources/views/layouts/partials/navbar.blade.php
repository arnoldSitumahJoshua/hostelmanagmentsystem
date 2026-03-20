<nav class="navbar navbar-expand navbar-light navbar-bg">
    <a class="sidebar-toggle js-sidebar-toggle">
        <i class="hamburger align-self-center"></i>
    </a>

    <div class="navbar-collapse collapse">
        <ul class="navbar-nav navbar-align">
            {{-- Notifications Dropdown with Badge --}}
            <li class="nav-item dropdown">
                <a class="nav-icon dropdown-toggle" href="#" id="notificationsDropdown" data-bs-toggle="dropdown">
                    <div class="position-relative">
                        <i class="align-middle" data-feather="bell"></i>
                        <span class="indicator" id="notificationBadge">0</span>
                    </div>
                </a>
                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end py-0" aria-labelledby="notificationsDropdown">
                    <div class="dropdown-menu-header">
                        <div class="position-relative">
                            Notifications
                            <a href="{{ auth()->user()->is_admin ? route('admin.notifications.index') : route('student.notifications.index') }}" 
                               class="small text-muted float-end">View all</a>
                        </div>
                    </div>
                    <div class="list-group" id="notificationList" style="max-height: 300px; overflow-y: auto;">
                        <div class="text-center py-3">
                            <div class="spinner-border spinner-border-sm text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <span class="ms-2">Loading notifications...</span>
                        </div>
                    </div>
                    <div class="dropdown-menu-footer">
                        <a href="{{ auth()->user()->is_admin ? route('admin.notifications.index') : route('student.notifications.index') }}" 
                           class="text-muted">Show all notifications</a>
                    </div>
                </div>
            </li>

            {{-- Messages Dropdown with Badge --}}
            <li class="nav-item dropdown">
                <a class="nav-icon dropdown-toggle" href="#" id="messagesDropdown" data-bs-toggle="dropdown">
                    <div class="position-relative">
                        <i class="align-middle" data-feather="message-square"></i>
                        <span class="indicator" id="messageBadge">0</span>
                    </div>
                </a>
                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end py-0" aria-labelledby="messagesDropdown">
                    <div class="dropdown-menu-header">
                        <div class="position-relative">
                            Messages
                            <a href="#" class="small text-muted float-end">View all</a>
                        </div>
                    </div>
                    <div class="list-group" id="messageList" style="max-height: 300px; overflow-y: auto;">
                        <div class="text-center py-3">
                            <div class="spinner-border spinner-border-sm text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <span class="ms-2">Loading messages...</span>
                        </div>
                    </div>
                    <div class="dropdown-menu-footer">
                        <a href="#" class="text-muted">Show all messages</a>
                    </div>
                </div>
            </li>

            {{-- User Dropdown --}}
            <li class="nav-item dropdown">
                <a class="nav-icon dropdown-toggle d-inline-block d-sm-none" href="#" data-bs-toggle="dropdown">
                    <i class="align-middle" data-feather="settings"></i>
                </a>

                <a class="nav-link dropdown-toggle d-none d-sm-inline-block" href="#" data-bs-toggle="dropdown">
                    @if(auth()->user()->avatar)
                        <img src="{{ asset('storage/' . auth()->user()->avatar) }}" 
                             class="avatar img-fluid rounded-circle me-1" 
                             alt="{{ auth()->user()->name }}"
                             style="width: 32px; height: 32px; object-fit: cover;">
                    @else
                        <img src="{{ asset('img/avatars/avatar.jpg') }}" 
                             class="avatar img-fluid rounded-circle me-1" 
                             alt="{{ auth()->user()->name }}">
                    @endif
                    <span class="text-dark">{{ auth()->user()->name }}</span>
                    @if(auth()->user()->role && auth()->user()->role != 'super_admin')
                        <span class="badge bg-info ms-1">{{ ucfirst(auth()->user()->role) }}</span>
                    @endif
                </a>
                <div class="dropdown-menu dropdown-menu-end">
                    @if(auth()->user()->is_admin)
                        <a class="dropdown-item" href="{{ route('admin.settings') }}">
                            <i class="align-middle me-1" data-feather="settings"></i> Settings
                        </a>
                        <a class="dropdown-item" href="{{ route('admin.notifications.index') }}">
                            <i class="align-middle me-1" data-feather="bell"></i> Notifications
                            <span class="badge bg-danger float-end" id="userNotificationBadge">0</span>
                        </a>
                        @if(auth()->user()->role == 'super_admin')
                        <a class="dropdown-item" href="{{ route('admin.roles.index') }}">
                            <i class="align-middle me-1" data-feather="shield"></i> Role Management
                        </a>
                        @endif
                    @else
                        <a class="dropdown-item" href="{{ route('student.profile') }}">
                            <i class="align-middle me-1" data-feather="user"></i> Profile
                        </a>
                        <a class="dropdown-item" href="{{ route('student.notifications.index') }}">
                            <i class="align-middle me-1" data-feather="bell"></i> Notifications
                            <span class="badge bg-danger float-end" id="userNotificationBadge">0</span>
                        </a>
                    @endif
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="align-middle me-1" data-feather="log-out"></i> Log out
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </div>
            </li>
        </ul>
    </div>
</nav>

@push('scripts')
<script>
    // Function to fetch notifications
    function fetchNotifications() {
        const isAdmin = {{ auth()->user()->is_admin ? 'true' : 'false' }};
        const url = isAdmin ? '{{ route("admin.notifications.recent") }}' : '{{ route("student.notifications.recent") }}';
        
        fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            updateNotificationDropdown(data);
            updateNotificationBadges(data.unread_count || 0);
        })
        .catch(error => {
            console.error('Error fetching notifications:', error);
            // Show error message in dropdown
            document.getElementById('notificationList').innerHTML = `
                <a href="#" class="list-group-item">
                    <div class="text-center py-2 text-danger">
                        <i class="align-middle" data-feather="alert-circle"></i>
                        <span class="ms-2">Error loading notifications</span>
                    </div>
                </a>
            `;
            feather.replace();
        });
    }

    // Function to fetch messages (placeholder)
    function fetchMessages() {
        // Simulate loading
        setTimeout(() => {
            document.getElementById('messageList').innerHTML = `
                <a href="#" class="list-group-item">
                    <div class="text-center py-2">
                        <i class="text-muted" data-feather="message-circle"></i>
                        <span class="ms-2 text-muted">No new messages</span>
                    </div>
                </a>
            `;
            feather.replace();
        }, 500);
    }

    // Function to update notification dropdown
    function updateNotificationDropdown(data) {
        const list = document.getElementById('notificationList');
        
        if (data.notifications && data.notifications.length > 0) {
            let html = '';
            data.notifications.forEach(notification => {
                const bgClass = notification.is_read ? '' : 'bg-light';
                const iconClass = notification.type === 'info' ? 'text-info' :
                                 notification.type === 'success' ? 'text-success' :
                                 notification.type === 'warning' ? 'text-warning' : 'text-danger';
                
                const icon = notification.type === 'info' ? 'info' :
                            notification.type === 'success' ? 'check-circle' :
                            notification.type === 'warning' ? 'alert-triangle' : 'alert-circle';
                
                html += `
                    <a href="${notification.url}" class="list-group-item ${bgClass}">
                        <div class="row g-0 align-items-center">
                            <div class="col-2">
                                <i class="${iconClass}" data-feather="${icon}"></i>
                            </div>
                            <div class="col-10">
                                <div class="text-dark fw-bold">${notification.title}</div>
                                <div class="text-muted small mt-1">${notification.message}</div>
                                <div class="text-muted small mt-1">${notification.created_at}</div>
                            </div>
                        </div>
                    </a>
                `;
            });
            list.innerHTML = html;
        } else {
            list.innerHTML = `
                <a href="#" class="list-group-item">
                    <div class="text-center py-2">
                        <i class="text-muted" data-feather="bell-off"></i>
                        <span class="ms-2 text-muted">No notifications</span>
                    </div>
                </a>
            `;
        }
        
        // Re-initialize feather icons
        if (typeof feather !== 'undefined') {
            feather.replace();
        }
    }

    // Function to update notification badges
    function updateNotificationBadges(count) {
        const badges = document.querySelectorAll('#notificationBadge, #userNotificationBadge');
        badges.forEach(badge => {
            if (count > 0) {
                badge.textContent = count;
                badge.style.display = 'inline';
                badge.classList.add('bg-danger');
            } else {
                badge.style.display = 'none';
            }
        });
    }

    // Fetch notifications and messages on page load
    document.addEventListener('DOMContentLoaded', function() {
        fetchNotifications();
        fetchMessages();
        
        // Refresh notifications every 30 seconds
        setInterval(fetchNotifications, 30000);
        setInterval(fetchMessages, 30000);
    });
</script>
@endpush