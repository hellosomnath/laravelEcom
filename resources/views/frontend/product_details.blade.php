@extends('frontend.layout')

@section('page_title', ' | Product Details')

@section('content')

<div class="container">
    <div class="row medium-padding120">
        <div class="product-details">
            <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12">
                <div class="product-details-thumb">
                    <div class="swiper-container" data-effect="fade">
                        <!-- Additional required wrapper -->
                        <div class="swiper-wrapper">
                            <!-- Slides -->
                            <div class="product-details-img-wrap swiper-slide">
                            	@if ($product->product_image)
                            		<img src="{{ asset($product->product_image) }}" alt="book" data-swiper-parallax="-10">
                            	@else
                            		<img src="{{ asset('assets/frontend/img/no-image-icon-6.png') }}" alt="book" data-swiper-parallax="-10">
                            	@endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <div class="col-lg-6 col-lg-offset-1 col-md-6 col-md-offset-1 col-sm-6 col-sm-offset-1 col-xs-12 col-xs-offset-0">
                <div class="product-details-info">
                    <div class="product-details-info-price">${{ $product->product_price }}</div>
                    <h3 class="product-details-info-title">{{ $product->product_name }}</h3>
                    <p class="product-details-info-text">{{ $product->product_desc }}</p>

                    <form action="{{ url('cart/add') }}" method="post">
                    	@csrf
                    	<input type="hidden" name="product_id" value="{{ $product->id }}">
	                    <div class="quantity">
	                        <a href="#" class="quantity-minus quantity-minus-d">-</a>
	                        <input name="qty" title="Qty" class="email input-text qty text" type="text" value="1">
	                        <a href="#" class="quantity-plus quantity-plus-d">+</a>
	                    </div>

	                    <button class="btn btn-medium btn--primary">
	                        <span class="text">Add to Cart</span>
	                        <i class="seoicon-commerce"></i>
	                        <span class="semicircle"></span>
	                    </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- End Books products grid -->

@endsection