<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="description" content="Hostel Management System - Student Registration">
	<meta name="author" content="Your Name">

	<link rel="preconnect" href="https://fonts.gstatic.com">
	<link rel="shortcut icon" href="{{ asset('img/icons/icon-48x48.png') }}" />

	<title>Student Registration | Hostel Management System</title>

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
							<h1 class="h2">Get started</h1>
							<p class="lead">
								Create your student account to access the hostel booking system
							</p>
						</div>

						<div class="card">
							<div class="card-body">
								<div class="m-sm-3">
									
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
								
									<form method="POST" action="{{ route('register') }}">
										@csrf
										
										<div class="mb-3">
											<label class="form-label">Full Name</label>
											<input class="form-control form-control-lg @error('name') is-invalid @enderror" 
												type="text" name="name" 
												placeholder="Enter your full name" 
												value="{{ old('name') }}" required />
											@error('name')
												<div class="invalid-feedback">{{ $message }}</div>
											@enderror
										</div>
										
										<div class="mb-3">
											<label class="form-label">Email</label>
											<input class="form-control form-control-lg @error('email') is-invalid @enderror" 
												type="email" name="email" 
												placeholder="Enter your email" 
												value="{{ old('email') }}" required />
											@error('email')
												<div class="invalid-feedback">{{ $message }}</div>
											@enderror
										</div>
										
										<div class="mb-3">
											<label class="form-label">Registration Number</label>
											<input class="form-control form-control-lg @error('registration_number') is-invalid @enderror" 
												type="text" name="registration_number" 
												placeholder="Enter your registration number" 
												value="{{ old('registration_number') }}" required />
											@error('registration_number')
												<div class="invalid-feedback">{{ $message }}</div>
											@enderror
										</div>

										<div class="row">
											<div class="col-md-6">
												<div class="mb-3">
													<label class="form-label">Gender <span class="text-danger">*</span></label>
													<select class="form-select @error('gender') is-invalid @enderror" name="gender" required>
														<option value="">Select Gender</option>
														<option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
														<option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
														<option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Other</option>
													</select>
													@error('gender')
														<div class="invalid-feedback">{{ $message }}</div>
													@enderror
												</div>
											</div>
										</div>
										
										<div class="mb-3">
											<label class="form-label">Phone Number (Optional)</label>
											<input class="form-control form-control-lg @error('phone') is-invalid @enderror" 
												type="text" name="phone" 
												placeholder="Enter your phone number" 
												value="{{ old('phone') }}" />
											@error('phone')
												<div class="invalid-feedback">{{ $message }}</div>
											@enderror
										</div>
										
										<div class="mb-3">
											<label class="form-label">Address (Optional)</label>
											<textarea class="form-control @error('address') is-invalid @enderror" 
												name="address" rows="2" 
												placeholder="Enter your address">{{ old('address') }}</textarea>
											@error('address')
												<div class="invalid-feedback">{{ $message }}</div>
											@enderror
										</div>
										
										<div class="mb-3">
											<label class="form-label">Password</label>
											<input class="form-control form-control-lg @error('password') is-invalid @enderror" 
												type="password" name="password" 
												placeholder="Create a password (min. 8 characters)" required />
											@error('password')
												<div class="invalid-feedback">{{ $message }}</div>
											@enderror
										</div>
										
										<div class="mb-3">
											<label class="form-label">Confirm Password</label>
											<input class="form-control form-control-lg" 
												type="password" name="password_confirmation" 
												placeholder="Confirm your password" required />
										</div>
										
										<div class="d-grid gap-2 mt-3">
											<button type="submit" class="btn btn-lg btn-primary">Register</button>
										</div>
									</form>
								</div>
							</div>
						</div>
						<div class="text-center mb-3">
							Already have an account? <a href="{{ route('login') }}">Sign in</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</main>

	<script src="{{ asset('js/app.js') }}"></script>
</body>

</html>