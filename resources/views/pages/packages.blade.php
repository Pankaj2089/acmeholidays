@extends('layout.default')
@section('content')
@if(isset($inner_pages->id))
@section('title',strip_tags($inner_pages->seo_title))
@section('description',strip_tags($inner_pages->seo_description))
@section('keywords',strip_tags($inner_pages->seo_keyword))
@section('robots',strip_tags($inner_pages->robot_tags))
@endif

<!-- About Us -->
@include('page-element.packages')
<!-- Tour Booking Start -->
@include('page-element.booking_form')
<!-- Tour Booking End -->

@endsection