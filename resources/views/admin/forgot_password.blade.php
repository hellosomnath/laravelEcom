@extends('admin.layout')

@section('title', ' | Forgot Password')

@section('content')
<div class="container">
	<div class="row">
		<div class="col-md-6 offset-md-3 my-3">
			<h2>Reset Your Password</h2>
			{{ session()->get('success') }}
			<hr>
			<form action="{{ url('admin/forgot-password') }}" method="post" enctype="multipart/form-data">
				@csrf
				<div class="form-group my-2">
					<label>Email <em class="text-danger">*</em></label>
					<input type="email" name="email" class="form-control" placeholder="Email" value="{{ auth()->user()->email }}" readonly="">
				</div>
				<div class="form-group my-2">
					<label>Password <em class="text-danger">*</em></label>
					<input type="password" name="password" class="form-control" value="{{ old('password') }}" placeholder="Password">
					@error('password')
					<em class="text-danger">{{ $message }}</em>
					@enderror
				</div>
				<div class="form-group my-2">
					<label>New Password <em class="text-danger">*</em></label>
					<input type="password" name="new_password" class="form-control" value="{{ old('new_password') }}" placeholder="New Password">
					@error('new_password')
					<em class="text-danger">{{ $message }}</em>
					@enderror
				</div>
				<div class="form-group my-2">
					<label>Confirm Password <em class="text-danger">*</em></label>
					<input type="password" name="confirm_password" class="form-control" value="{{ old('confirm_password') }}" placeholder="Confirm Password">
					@error('confirm_password')
					<em class="text-danger">{{ $message }}</em>
					@enderror
				</div>
				<em class="text-secondary float-end">all fields are mandatory</em><br>
				<button type="submit" class="btn btn-success float-end">Submit</button>
			</form>
		</div>
	</div>
</div>
@endsection