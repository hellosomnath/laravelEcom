@extends('frontend.layout')
@section('page_title', ' | Home')

@section('content')

<div class="container">
	<div class="row pt120">
		<div class="books-grid">

			<div class="row mb30">
				@foreach ($products as $product)
					<div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 my-2">
						<div class="books-item">
							<div class="books-item-thumb">
								@if ($product->product_image)
									<img src="{{ asset($product->product_image) }}" alt="book">
								@else
									<img src="{{ asset('assets/frontend/img/no-image-icon-6.png') }}" alt="book">
								@endif
								<div class="new">New</div>
								<div class="sale">Sale</div>
								<div class="overlay overlay-books"></div>
							</div>

							<div class="books-item-info">
								<h5 class="books-title">
									<a href="{{ url('product-details/' . $product->id )}}">{{ $product['product_name'] }}</a>
								</h5>

								<div class="books-price">${{ $product->product_price }}</div>
							</div>

		                    <form action="{{ url('cart/add') }}" method="post">
		                    	@csrf
		                    	<input type="hidden" name="product_id" value="{{ $product->id }}">
		                    	<input name="qty" title="Qty" type="hidden" value="1">

			                    <button class="btn btn-small btn--dark add">
									<span class="text">Add to Cart</span>
									<i class="seoicon-commerce"></i>
								</button>
		                    </form>
							

						</div>
					</div>
				@endforeach				
			</div>

			<div class="row pb120">

				<div class="col-lg-12">

					{{ $products->links('vendor.pagination.custom') }}

				</div>

			</div>
		</div>
	</div>
</div>

@endsection