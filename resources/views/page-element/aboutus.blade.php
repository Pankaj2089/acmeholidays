
<!-- Footer Start -->
@php
$pageData = \App\Helpers\Helper::pageData(1);
@endphp
<!-- About Start -->
<div class="container-fluid about py-5">
    <div class="container py-5">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5">
                <div class="h-100" style="border: 50px solid; border-color: transparent #cb2828 transparent #cb2828;">
                    <img src="{{ asset('public/img/about-img.jpg') }}" class="img-fluid w-100 h-100" alt="">
                </div>
            </div>
            <div class="col-lg-7" style="background: linear-gradient(rgba(255, 255, 255, .8), rgba(255, 255, 255, .8)), url({{ asset('public/img/about-img-1.png') }});">
                <h5 class="section-about-title pe-3">{{ $pageData->title }}</h5>
                <h1 class="mb-4">{{ $pageData->heading }} <span class="text-primary">{{ $pageData->sub_heading }}</span></h1>
                {!! $pageData->description !!}
                <a class="btn btn-primary rounded-pill py-3 px-5 mt-2" href="{{ url('/about-us') }}">Read More</a>
            </div>
        </div>
    </div>
</div>
<!-- About End -->