<header class="header" id="site-header">
	<div class="container">
		<div class="header-content-wrapper">
			<ul class="nav-add">
				<li class="float-start">
					<a class="mx-3" href="{{ url('/') }}">Shop</a>
				</li>
				<li class="cart">

					<a href="javascript:void(0)" class="js-cart-animate">
						<i class="seoicon-basket"></i>
						<span class="cart-count">{{ Cart::content()->count() }}</span>
					</a>

					<div class="cart-popup-wrap">
						<div class="popup-cart">
							@if (Cart::content()->count() == 0)
								<h4 class="title-cart">No products in the cart!</h4>
								<p class="subtitle">Please make your choice.</p>
								<a href="{{ url('/') }}" class="btn btn-small btn--dark">
									<span class="text">view all catalog</span>
								</a>
							@else
								<h4 class="title-cart text-center my-2">{{ Cart::content()->count() }} items in your cart</h4>
								<a href="{{ url('/cart') }}" class="btn btn-medium btn--light-green btn-hover-shadow">
									<span class="text">Cart</span>
									<span class="semicircle"></span>
								</a>
							@endif
							
						</div>
					</div>
				</li>
			</ul>
		</div>
	</div>
</header>