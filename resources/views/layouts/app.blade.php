<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="description" content="Hostel Management System">
	<meta name="author" content="Your Name">
	<meta name="keywords" content="hostel, management, student, booking, admin">

	<meta name="csrf-token" content="{{ csrf_token() }}">
	<!-- Toastr CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

	<link rel="preconnect" href="https://fonts.gstatic.com">
	<link rel="shortcut icon" href="{{ asset('img/icons/icon-48x48.png') }}" />

	<title>@yield('title', 'Hostel Management System')</title>

	<link href="{{ asset('css/app.css') }}" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
	
	@stack('styles')
</head>

<body>
	<div class="wrapper">
		@include('layouts.partials.sidebar')

		<div class="main">
			@include('layouts.partials.navbar')

			<main class="content">
				<div class="container-fluid p-0">
					@yield('content')
				</div>
			</main>

			@include('layouts.partials.footer')
		</div>
	</div>

	<!-- Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script>
    // Configure toastr options
    toastr.options = {
        "closeButton": true,
        "debug": false,
        "newestOnTop": true,
        "progressBar": true,
        "positionClass": "toast-top-right",
        "preventDuplicates": false,
        "onclick": null,
        "showDuration": "300",
        "hideDuration": "1000",
        "timeOut": "5000",
        "extendedTimeOut": "1000",
        "showEasing": "swing",
        "hideEasing": "linear",
        "showMethod": "fadeIn",
        "hideMethod": "fadeOut"
    };
</script>

<script>
    // Display toast notifications
    document.addEventListener('DOMContentLoaded', function() {
        @if(session('toast'))
            toastr.{{ session('toast')['type'] }}(
                '{{ session('toast')['message'] }}', 
                '{{ session('toast')['title'] }}'
            );
        @endif
        
        @if(session('success'))
            toastr.success('{{ session('success') }}', 'Success!');
        @endif
        
        @if(session('error'))
            toastr.error('{{ session('error') }}', 'Error!');
        @endif
        
        @if(session('warning'))
            toastr.warning('{{ session('warning') }}', 'Warning!');
        @endif
        
        @if(session('info'))
            toastr.info('{{ session('info') }}', 'Info');
        @endif
    });
</script>
	<script src="{{ asset('js/app.js') }}"></script>
	<!-- SweetAlert2 CDN Fallback -->
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
	<script>
		// Check if Swal is loaded, if not, it will be from CDN
		if (typeof Swal === 'undefined' && typeof window.Swal === 'undefined') {
			console.error('SweetAlert2 not loaded');
		} else {
			console.log('SweetAlert2 loaded successfully');
		}
	</script>
	@stack('scripts')

    {{-- Add this temporarily to debug --}}
<script>
    function debugNotifications() {
        const isAdmin = {{ auth()->user()->is_admin ? 'true' : 'false' }};
        const url = isAdmin ? '{{ route("admin.notifications.recent") }}' : '{{ route("student.notifications.recent") }}';
        
        console.log('Fetching from:', url);
        
        fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => {
            console.log('Response status:', response.status);
            return response.json();
        })
        .then(data => {
            console.log('Notification data:', data);
        })
        .catch(error => {
            console.error('Error:', error);
        });
    }

    // Call it on page load
    document.addEventListener('DOMContentLoaded', function() {
        debugNotifications();
    });
</script>
</body>

</html>