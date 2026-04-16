@extends('admin.layout')

@section('title', ' | Edit Product')

@section('content')

<div class="container">
	<div class="row">
		<div class="col-md-6 offset-md-3">
			<form action="{{ url('admin/product/edit/'.$product->id) }}" method="post" enctype="multipart/form-data">
				@csrf
				@method('PUT')
				<div class="form-group my-2">
					<label>Name <em class="text-danger">*</em></label>
					<input type="text" name="product_name" class="form-control" placeholder="Name" value="{{ $product->product_name }}">
					@error('product_name')
					<em class="text-danger">{{ $message }}</em>
					@enderror
				</div>
				<div class="form-group my-2">
					<label>Price <em class="text-danger">*</em></label>
					<input type="text" name="product_price" class="form-control" placeholder="Price" value="{{ $product->product_price }}">
					@error('product_price')
					<em class="text-danger">{{ $message }}</em>
					@enderror
				</div>
				<div class="form-group my-2">
					<label>Image</label>
					<input type="file" name="product_image" class="form-control" placeholder="Image" >
					@if ($product->product_image)
					<img src="{{ asset($product->product_image) }}" alt="img" height="100px">
					@endif
					@error('product_image')
					<em class="text-danger">{{ $message }}</em>
					@enderror
				</div>
				<div class="form-group my-2">
					<label>Description <em class="text-danger">*</em></label>
					<textarea name="product_desc" class="form-control">{{ $product->product_desc }}</textarea>
					@error('product_desc')
					<em class="text-danger">{{ $message }}</em>
					@enderror
				</div>
				<em class="text-warning">* fields are mandatory field</em><br>
				<button type="submit" class="btn btn-sm btn-success float-end">Submit</button>
				<a class="btn btn-sm btn-secondary float-end mx-2" href="{{ url('/admin/manage-products') }}">Back</a>
			</form>
		</div>
	</div>
</div>

@endsection