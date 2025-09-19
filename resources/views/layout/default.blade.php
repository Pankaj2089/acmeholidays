@php
$siteUrl = env('SITE_URL');
@endphp
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>@yield('title')</title>
    <!-- Favicon-->
	<link rel="icon" href="{{ URL::asset('public/favicon.png') }}" type="image/x-icon">
    <meta name="description" content="@yield('description')">
    <meta name="keywords" content="@yield('keywords')">
    <meta name="robots" content="@yield('robots')" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
	<!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@500;600&family=Roboto&display=swap" rel="stylesheet"> 

    <!-- Icon Font Stylesheet -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="{{ asset('public/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">
    <link href="{{ asset('public/lib/lightbox/css/lightbox.min.css') }}" rel="stylesheet">


    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{ asset('public/css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="{{ asset('public/css/style.css') }}" rel="stylesheet">

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>

    <meta name="google-site-verification" content="Es46_t1KTwIpuQCUWad1xA3jCj_pCUL0HmsivGEJPmM" />
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-KK61L9SX3Y"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
    
      gtag('config', 'G-KK61L9SX3Y');
    </script>

    <script type="text/javascript">
	//Seup csrf token in header
	$.ajaxSetup({
		headers: { 'X-CSRF-Token' : '{{ csrf_token() }}' }
	});	
	</script>
    <script>
	var SiteUrl = '<?= $siteUrl ?>';
</script>
</head>
<body>
 
@include('element.header')

@yield('content')

@include('element.footer')

<!-- JavaScript Libraries -->

<!-- Back to Top -->
<a href="#" class="btn btn-primary btn-primary-outline-0 btn-md-square back-to-top"><i class="fa fa-arrow-up"></i></a>   

        
<!-- JavaScript Libraries -->

<script src="{{ asset('public/lib/easing/easing.min.js') }}"></script>
<script src="{{ asset('public/lib/waypoints/waypoints.min.js') }}"></script>
<script src="{{ asset('public/lib/owlcarousel/owl.carousel.min.js') }}"></script>
<script src="{{ asset('public/lib/lightbox/js/lightbox.min.js') }}"></script>

<!----JS Start--->

<script src="{{ asset('public/js/sweet-alert.min.js') }}" ></script>
<!-- Template Javascript -->
<script src="{{ asset('public/js/main.js') }}"></script>

</body>
</html>