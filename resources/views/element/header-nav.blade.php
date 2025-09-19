<!-- Topbar Start -->
@php
$settingData = \App\Helpers\Helper::settings();
$currentAction = request()->route()->getName();
@endphp
<div class="container-fluid bg-primary px-5 d-none d-lg-block">
    <div class="row gx-0">
        <div class="col-lg-8 text-center text-lg-start mb-2 mb-lg-0">
            <div class="d-inline-flex align-items-center" style="height: 45px;">
                <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-2" href=""><i class="fab fa-twitter fw-normal"></i></a>
                <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-2" href=""><i class="fab fa-facebook-f fw-normal"></i></a>
                <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-2" href=""><i class="fab fa-linkedin-in fw-normal"></i></a>
                <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-2" href=""><i class="fab fa-instagram fw-normal"></i></a>
                <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle" href=""><i class="fab fa-youtube fw-normal"></i></a>
            </div>
        </div>
        <div class="col-lg-4 text-center text-lg-end">
            <div class="d-inline-flex align-items-center" style="height: 45px;">
                <a href="tel:+{{ $settingData->mobile }}"><small class="me-3 text-light"><i class="fa fa-mobile me-2"></i>+{{ $settingData->mobile }}</small></a>
                <a href="mailto:{{ $settingData->admin_email }}"><small class="me-3 text-light"><i class="fa fa-envelope me-2"></i>{{ $settingData->admin_email }}</small></a>
                
            </div>
        </div>
    </div>
</div>
<!-- Topbar End -->

<!-- Navbar & Hero Start -->
<div class="container-fluid position-relative p-0">
    <nav class="navbar navbar-expand-lg navbar-light px-4 px-lg-5 py-3 py-lg-0">
        <a href="{{ url('/') }}" class="navbar-brand p-0">
            @if (!empty($settingData->logo) )
                <img src="{{ asset('public/admin/images/profile/'.$settingData->logo) }}" alt="Logo">
            @else
            <h1 class="m-0"><i class="fa fa-map-marker-alt me-3"></i>{{ $settingData->company_name }}</h1>
            @endif
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="fa fa-bars"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto py-0">
                <a href="{{ url('/') }}" class="nav-item nav-link {{ $currentAction == 'home' ? 'active':''  }}">Home</a>
                <a href="{{ url('/about-us') }}" class="nav-item nav-link {{ $currentAction == 'about-us' ? 'active':''  }}">About</a>
                <a href="{{ url('/services') }}" class="nav-item nav-link {{ $currentAction == 'services' ? 'active':''  }}">Services</a>
                <a href="{{ url('/packages') }}" class="nav-item nav-link {{ $currentAction == 'packages' ? 'active':''  }}">Packages</a>
                <a href="{{ url('/gallery') }}" class="nav-item nav-link {{ $currentAction == 'gallery' ? 'active':''  }}">Gallery</a>
                <a href="{{ url('/blog') }}" class="nav-item nav-link {{ $currentAction == 'blog' ? 'active':''  }}">Blog</a>
            </div>
            <a href="{{ url('/contact-us') }}" class="btn btn-primary rounded-pill py-2 px-4 ms-lg-4">Contact Us</a>
        </div>
    </nav>
 @if (!in_array($currentAction,['package-detail', 'blog-details', 'page']))
@if ($currentAction == 'home')
    @include('element.slider')
@else
@php
    $pageHeading = 'About Us';
    if($currentAction == 'services'){
        $pageHeading = 'Services';
    }else if($currentAction == 'packages'){
        $pageHeading = 'Packages';
    }else if($currentAction == 'blog'){
        $pageHeading = 'Our Blog';
    }
@endphp
 <!-- Header Start -->
 <div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h3 class="text-white display-3 mb-4">{{ $pageHeading }}</h1>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
            <li class="breadcrumb-item active text-white">{{ $pageHeading }}</li>
        </ol>    
    </div>
</div>
<!-- Header End -->
@endif
@endif
<!-- Navbar & Hero End -->