<!DOCTYPE html>
<html lang="en">
<head lang="en">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <title>Ecom @yield('page_title')</title>

    <link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/frontend/css/fonts.css'); }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/frontend/css/crumina-fonts.css'); }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/frontend/css/normalize.css'); }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/frontend/css/grid.css'); }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/frontend/css/styles.css'); }}">

    <!--Plugins styles-->

    <link rel="stylesheet" type="text/css" href="{{ asset('assets/frontend/css/jquery.mCustomScrollbar.min.css'); }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/frontend/css/swiper.min.css'); }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/frontend/css/primary-menu.css'); }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/frontend/css/magnific-popup.css'); }}">

    <!--Styles for RTL-->

    <!--<link rel="stylesheet" type="text/css" href="css/rtl.css">-->

    <!--External fonts-->

    {{-- <link href='https://fonts.googleapis.com/css?family=Varela+Round' rel='stylesheet' type='text/css'> --}}

</head>

<body class=" ">

@include('frontend.partials._header')

<div class="content-wrapper">

    <div class="container">
        <div class="row pt120">
            <div class="col-lg-8 col-lg-offset-2">
                <div class="heading align-center mb60">
                    <h4 class="h1 heading-title">Laravel E-commerce</h4>
                    <p class="heading-text">Buy books, and we ship to you.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- End Books products grid -->
	
	@yield('content')

</div>

<!-- Footer -->

@include('frontend.partials._footer')

<script src="{{ asset('assets/frontend/js/jquery-2.1.4.min.js') }}"></script>
<script src="{{ asset('assets/frontend/js/crum-mega-menu.js') }}"></script>
<script src="{{ asset('assets/frontend/js/swiper.jquery.min.js') }}"></script>
<script src="{{ asset('assets/frontend/js/theme-plugins.js') }}"></script>
<script src="{{ asset('assets/frontend/js/main.js') }}"></script>
<script src="{{ asset('assets/frontend/js/form-actions.js') }}"></script>
<script src="{{ asset('assets/frontend/js/velocity.min.js') }}"></script>
<script src="{{ asset('assets/frontend/js/ScrollMagic.min.js') }}"></script>
<script src="{{ asset('assets/frontend/js/animation.velocity.min.js') }}"></script>

<!-- ...end JS Script -->

</body>
</html>