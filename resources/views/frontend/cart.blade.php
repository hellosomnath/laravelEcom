@extends('frontend.layout')

@section('page_title', ' | Cart')

@section('content')

<div class="container-fluid">
	<div class="row bg-border-color medium-padding120">
		<div class="container">
			<div class="row">

				<div class="col-lg-12">

					<div class="cart">

						<h1 class="cart-title">In Your Shopping Cart: <span class="c-primary"> {{ Cart::content()->count() }} items</span></h1>

					</div>

					<form action="#" method="post" class="cart-main">

						<table class="shop_table cart">
							<thead class="cart-product-wrap-title-main">
								<tr>
									<th class="product-remove">&nbsp;</th>
									<th class="product-thumbnail">Product</th>
									<th class="product-price">Price</th>
									<th class="product-quantity">Quantity</th>
									<th class="product-subtotal">Total</th>
								</tr>
							</thead>
							<tbody>

								@foreach (Cart::content() as $product)
								<tr class="cart_item">

									<td class="product-remove">
										<a href="{{ url('cart/delete/' . $product->rowId)}}" class="product-del remove" title="Remove this item">
											<i class="seoicon-delete-bold"></i>
										</a>
									</td>

									<td class="product-thumbnail">

										<div class="cart-product__item">
											<a href="#">
												@if ($product->model->product_image)
												<img src="{{ asset($product->model->product_image) }}" alt="product" class="attachment-shop_thumbnail size-shop_thumbnail wp-post-image" style="max-height: 50px;">
												@else
												<img src="{{ asset('assets/frontend/img/no-image-icon-6.png') }}" alt="product" class="attachment-shop_thumbnail size-shop_thumbnail wp-post-image" style="max-height: 50px;">
												@endif
											</a>
											<div class="cart-product-content">
												<p class="cart-author"></p>
												<h5 class="cart-product-title">{{ $product->name }}</h5>
											</div>
										</div>
									</td>

									<td class="product-price">
										<h5 class="price amount">${{ $product->price }}</h5>
									</td>

									<td class="product-quantity">

										<div class="quantity">
											<a href="{{ url('cart/decr/' . $product->rowId . '/' . $product->qty) }}" class="quantity-minus">-</a>
											<input title="Qty" class="email input-text qty text" type="text" placeholder="{{ $product->qty }}" value="{{ $product->qty }}" readonly>
											<a href="{{ url('cart/incr/' . $product->rowId . '/' . $product->qty) }}" class="quantity-plus">+</a>
										</div>

									</td>

									<td class="product-subtotal">
										<h5 class="total amount">${{ number_format($product->total()) }}</h5>
									</td>

								</tr>
								@endforeach


								{{-- <tr>
									<td colspan="5" class="actions">

										<div class="coupon">
											<input name="coupon_code" class="email input-standard-grey" value="" placeholder="Coupon code" type="text">
											<div class="btn btn-medium btn--breez btn-hover-shadow">
												<span class="text">Apply Coupon</span>
												<span class="semicircle--right"></span>
											</div>
										</div>

										<div class="btn btn-medium btn--dark btn-hover-shadow">
											<span class="text">Apply Coupon</span>
											<span class="semicircle"></span>
										</div>

									</td>
								</tr> --}}

							</tbody>
						</table>


					</form>

					<div class="cart-total">
						@if (Cart::content()->count() == 0)
							<h4 class="title-cart">No products in the cart!</h4>
							<p class="subtitle">Please make your choice.</p>
							<a href="{{ url('/') }}" class="btn btn-small btn--dark">
								<span class="text">view all catalog</span>
							</a>
						@else
							<h3 class="cart-total-title">Cart Totals</h3>
							<h5 class="cart-total-total">Total: <span class="price">${{ number_format(Cart::total()) }}</span></h5>
							<a href="{{ url('/checkout') }}" class="btn btn-medium btn--light-green btn-hover-shadow">
								<span class="text">Checkout</span>
								<span class="semicircle"></span>
							</a>
						@endif
						
					</div>

				</div>

			</div>
		</div>
	</div>
</div>

<!-- End Books products grid -->

@endsection