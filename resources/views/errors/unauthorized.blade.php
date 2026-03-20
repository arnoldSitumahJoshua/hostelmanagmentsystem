<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="description" content="Hostel Management System - Unauthorized">
	<meta name="author" content="Your Name">

	<link rel="preconnect" href="https://fonts.gstatic.com">
	<link rel="shortcut icon" href="{{ asset('img/icons/icon-48x48.png') }}" />

	<title>Unauthorized Access | Hostel Management System</title>

	<link href="{{ asset('css/app.css') }}" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
</head>

<body>
	<main class="d-flex w-100">
		<div class="container d-flex flex-column">
			<div class="row vh-100">
				<div class="col-sm-10 col-md-8 col-lg-6 col-xl-5 mx-auto d-table h-100">
					<div class="d-table-cell align-middle">

						<div class="text-center">
							<h1 class="display-1 fw-bold">403</h1>
							<p class="h2">Unauthorized Access</p>
							<p class="lead fw-normal mt-3 mb-4">
								You don't have permission to access this page.
							</p>
							
							@guest
								<a href="{{ route('login') }}" class="btn btn-primary btn-lg">Go to Login</a>
							@else
								@if(auth()->user()->is_admin)
									<a href="{{ route('admin.dashboard') }}" class="btn btn-primary btn-lg">Go to Dashboard</a>
								@else
									<a href="{{ route('student.dashboard') }}" class="btn btn-primary btn-lg">Go to Dashboard</a>
								@endif
							@endguest
							
							<a href="{{ url()->previous() }}" class="btn btn-secondary btn-lg ms-2">Go Back</a>
						</div>

					</div>
				</div>
			</div>
		</div>
	</main>

	<script src="{{ asset('js/app.js') }}"></script>
</body>

</html>