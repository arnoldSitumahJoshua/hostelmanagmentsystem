<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="description" content="Hostel Management System - Forgot Password">
	<meta name="author" content="Your Name">

	<link rel="preconnect" href="https://fonts.gstatic.com">
	<link rel="shortcut icon" href="{{ asset('img/icons/icon-48x48.png') }}" />

	<title>Forgot Password | Hostel Management System</title>

	<link href="{{ asset('css/app.css') }}" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
</head>

<body>
	<main class="d-flex w-100">
		<div class="container d-flex flex-column">
			<div class="row vh-100">
				<div class="col-sm-10 col-md-8 col-lg-6 col-xl-5 mx-auto d-table h-100">
					<div class="d-table-cell align-middle">

						<div class="text-center mt-4">
							<h1 class="h2">Forgot Password</h1>
							<p class="lead">
								Enter your email to receive a password reset link
							</p>
						</div>

						<div class="card">
							<div class="card-body">
								<div class="m-sm-3">
									
									@if(session('status'))
										<div class="alert alert-success alert-dismissible" role="alert">
											<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
											<div class="alert-message">
												{{ session('status') }}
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
								
									<form method="POST" action="{{ route('password.email') }}">
										@csrf
										
										<div class="mb-3">
											<label class="form-label">Email</label>
											<input class="form-control form-control-lg @error('email') is-invalid @enderror" 
												type="email" name="email" 
												placeholder="Enter your registered email" 
												value="{{ old('email') }}" required />
											@error('email')
												<div class="invalid-feedback">{{ $message }}</div>
											@enderror
										</div>
										
										<div class="d-grid gap-2 mt-3">
											<button type="submit" class="btn btn-lg btn-primary">Send Reset Link</button>
										</div>
									</form>
								</div>
							</div>
						</div>
						<div class="text-center mb-3">
							<a href="{{ route('login') }}">Back to Login</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</main>

	<script src="{{ asset('js/app.js') }}"></script>
</body>

</html>