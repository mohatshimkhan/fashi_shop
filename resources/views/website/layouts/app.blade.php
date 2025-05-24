<!DOCTYPE html>
<html lang="zxx">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="Fashi Template">
    <meta name="keywords" content="Fashi, unica, creative, html">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ config('app.name', 'Fashi') }}</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css?family=Muli:300,400,500,600,700,800,900&display=swap" rel="stylesheet">

    <!-- Css Styles -->
    <link rel="stylesheet" href="{{ asset('website_assets/css/bootstrap.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('website_assets/css/font-awesome.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('website_assets/css/themify-icons.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('website_assets/css/elegant-icons.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('website_assets/css/owl.carousel.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('website_assets/css/nice-select.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('website_assets/css/jquery-ui.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('website_assets/css/slicknav.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('website_assets/css/style.css') }}" type="text/css">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    @yield('custom_css')
</head>

<body>
    <!-- Page Preloder -->
    <div id="preloder">
        <div class="loader"></div>
    </div>

    <!-- Header Section Begin -->
    @include('website.partials.header')
    <!-- Header End -->

    <!-- Content -->

        @yield('content')

    <!-- Content End -->

    <!-- Partner Logo Section Begin -->
    @include('website.partials.partner_logo')
    <!-- Partner Logo Section End -->

    <!-- Footer Section Begin -->
    @include('website.partials.footer')
    <!-- Footer Section End -->

    <!-- Js Plugins -->
    <script src="{{ asset('website_assets/js/jquery-3.3.1.min.js') }}"></script>
    <script src="{{ asset('website_assets/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('website_assets/js/jquery-ui.min.js') }}"></script>
    <script src="{{ asset('website_assets/js/jquery.countdown.min.js') }}"></script>
    <script src="{{ asset('website_assets/js/jquery.nice-select.min.js') }}"></script>
    <script src="{{ asset('website_assets/js/jquery.zoom.min.js') }}"></script>
    <script src="{{ asset('website_assets/js/jquery.dd.min.js') }}"></script>
    <script src="{{ asset('website_assets/js/jquery.slicknav.js') }}"></script>
    <script src="{{ asset('website_assets/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('website_assets/js/main.js') }}"></script>

    <script type="text/javascript">
    function addToCart(id){
        $.ajax({
            url: '{{ route("cart.addToCart") }}',
            type: 'post',
            data: { id:id },
            dataType: 'json',
            success: function(response){

                if(response.status==true){
                    window.location.href = "{{ route('cart.index') }}";
                } else {
                    alert(response.message);
                }
            }
        });
    }
    </script>

    <script type="text/javascript">
        $.ajaxSetup({
            headers: { 
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
    </script>
    
    @yield('custom_js')
</body>

</html>