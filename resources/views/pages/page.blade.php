@extends('layout.default')
@section('content')
@if(isset($inner_pages->id))
@section('title',strip_tags($inner_pages->seo_title))
@section('description',strip_tags($inner_pages->seo_description))
@section('keywords',strip_tags($inner_pages->seo_keyword))
@section('robots',strip_tags($inner_pages->robot_tags))
@endif
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h3 class="text-white display-3 mb-4">{!! $inner_pages->title !!}</h1>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
            <li class="breadcrumb-item active text-white">{!! $inner_pages->title !!}</li>
        </ol>    
    </div>
</div>
<div class="container-fluid contact bg-light py-5">
    <div class="container py-5">
        <div class="row g-5 align-items-center">
            <div class="col-lg-12">
                {!! $inner_pages->description !!}
            </div>
        </div>
    </div>
</div>
@endsection