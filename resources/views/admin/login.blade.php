<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/bootstrap.min.css') }}">
	<title>Ecom | Login</title>
	<style type="text/css">
		body {
			background-color: lightyellow;
		}
	</style>
</head>
<body>
	<div class="container">
		<div class="row">
			<div class="col-md-6 offset-md-3 my-5">
				<h2>Login</h2>
				@if (session()->get('status'))
					<div class="alert alert-info">
						{{ session()->get('status') }}
					</div>
				@endif
				<hr>
				<form action="{{ url('admin/signin') }}" method="post" enctype="multipart/form-data">
					@csrf
					<div class="form-group">
						<label>Email <em class="text-danger">*</em></label>
						<input type="email" name="email" class="form-control" placeholder="Email" value="{{ old('email') }}">
						@error('email')
						<em class="text-danger">{{ $message }}</em>
						@enderror
					</div>
					<div class="form-group my-2">
						<label>Password <em class="text-danger">*</em></label>
						<input type="password" name="password" class="form-control" value="{{ old('password') }}" placeholder="Password">
						@error('password')
						<em class="text-danger">{{ $message }}</em>
						@enderror
					</div>
					<em class="text-secondary float-end">all fields are mandatory</em><br>
					<button type="submit" class="btn btn-success float-end">Submit</button>
				</form>
			</div>
		</div>
	</div>
	<script type="text/javascript" src="{{ asset('assets/js/jquery.min.js') }}"></script>
	<script type="text/javascript" src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
</body>
</html>