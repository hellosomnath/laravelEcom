@extends('admin.layout')

@section('title', ' | Products')

@section('content')

<div class="container my-2">
	<div class="row">
		<div class="col-md-9">
			<h2 class="">Products</h2>
			@if (session()->get('status'))
			<div class="alert alert-info">
			    {{ session()->get('status') }}
			</div>
			@endif
		</div>
		<div class="col-md-3">
			<a href="{{ url('/admin/product/create') }}" class="btn btn-sm btn-outline-primary float-end" style="margin-top:10px">Create</a>
		</div>
	</div>
	@if (session('success'))
	<h5 class="text-success">{{ session('success') }}</h5>
	@endif
	<hr />
	@if (empty($products[0]))
	<h4 class="text-center">No data Found</h4>
	@else
	<table class="table table-hover">
		<thead>
			<tr>
				<th scope="col">#</th>
				<th scope="col">Image</th>
				<th scope="col">Name</th>
				<th scope="col">Price</th>
				<th>Action</th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ($products as $key => $product): ?>
			<tr>
				<td><?php echo $key+1; ?></td>
				<td>
					@if ($product['product_image'])
					<img src="{{ asset($product['product_image']) }}" alt="img" height="50px">
					@endif
				</td>
				<td><?php echo $product['product_name']; ?></td>
				<td><?php echo $product['product_price']; ?></td>
				<td>
					<a href="{{ url('admin/product/edit/' . $product['id']) }}" class="btn btn-outline-info btn-sm float-start">Edit</a>

					<form action="{{ url('admin/product/delete/' . $product['id']) }}" method="post">
						@csrf
						@method('delete')
						<a href="#" class="btn btn-outline-danger btn-sm float-start mx-2" onclick="$(this).closest('form').submit(); return false;">
						Delete
						</a>
					</form>
				</td>
			</tr>
			<?php endforeach ?>         
		</tbody>
	</table>
	{{$products->links()}}
	@endif
</div>

@endsection