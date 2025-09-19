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
            <li class="breadcrumb-item"><a href="{{ url('/blog') }}">Blogs</a></li>
            <li class="breadcrumb-item active text-white">{!! $details->title !!}</li>
        </ol>    
    </div>
</div>
<div class="container-fluid contact bg-light py-5">
    <div class="container py-5">
        <div class="mx-auto text-center mb-5" style="max-width: 900px;">
            <h5 class="section-title px-3">{!! $details->posted_by !!}</h5>
            
            <h6>{{ date('d M Y', strtotime($details->post_date)) }}</h6>
        </div>
        <div class="row g-5 align-items-center">
            <div class="col-lg-5">
                <img class="img-fluid w-100 rounded-top" src="{{ asset('public/admin/images/teams/'.$details->image) }}" alt="Image">
            </div>
            <div class="col-lg-7">
                {!! $details->description !!}
                
            </div>
        </div>
    </div>
</div>
@endsection