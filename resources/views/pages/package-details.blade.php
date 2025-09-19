@extends('layout.default')
@section('content')
@if(isset($details->id))
@section('title',strip_tags($details->seo_title))
@section('description',strip_tags($details->seo_description))
@section('keywords',strip_tags($details->seo_keyword))
@section('robots',strip_tags($details->robot_tags))
@endif
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h3 class="text-white display-3 mb-4">{!! $details->title !!}</h1>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ url('/packages') }}">Packages</a></li>
            <li class="breadcrumb-item active text-white">{!! $details->title !!}</li>
        </ol>    
    </div>
</div>
<!-- Package Details -->
<div class="container-fluid about py-5">
    <div class="container py-5">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5">
                <div class="h-100" style="border: 50px solid; border-color: transparent #cb2828 transparent #cb2828;">
                    <img src="{{ asset('public/img/products/'.$details->banner) }}" class="img-fluid w-100 h-100" alt="">
                </div>
            </div>
            <div class="col-lg-7" style="background: linear-gradient(rgba(255, 255, 255, .8), rgba(255, 255, 255, .8)), url({{ asset('public/img/about-img-1.png') }});">
                <h5 class="section-about-title pe-3">{{ $details->location }}</h5>
                <h1 class="mb-4">{{ $details->terrain }} <span class="text-primary">₹({{ $details->price }})</span></h1>
                <h3 class="mb-4">{{ $details->no_of_days }} Days <span class="text-primary">({{ $details->total_person }} Person)</span></h3>
                {!! $details->short_description !!}
                <p class="mt-4"><a class="btn btn-primary rounded-pill py-3 px-5 mt-4" href="#booking-form">Book Now</a></p>
            </div>
        </div>
        <div class="row mt-5 g-5 align-items-center">
            <div class="col-lg-12" style="background: linear-gradient(rgba(255, 255, 255, .8), rgba(255, 255, 255, .8)), url({{ asset('public/img/about-img-1.png') }});">
                {!! $details->description !!}
            </div>
        </div>
    </div>
</div>
<!-- Tour Booking Start -->
<div id="booking-form">
    @include('page-element.booking_form', ['packageID' => $details->id])
</div>
<!-- Tour Booking End -->
<!-- Package Details -->
@endsection