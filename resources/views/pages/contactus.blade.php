@extends('layout.default')
@section('content')
@if(isset($inner_pages->id))
@section('title',strip_tags($inner_pages->seo_title))
@section('description',strip_tags($inner_pages->seo_description))
@section('keywords',strip_tags($inner_pages->seo_keyword))
@section('robots',strip_tags($inner_pages->robot_tags))
@endif

@php
    $settingData = \App\Helpers\Helper::settings();
@endphp

<!-- Contact Start -->
<div class="container-fluid contact bg-light py-5">
    <div class="container py-5">
        <div class="mx-auto text-center mb-5" style="max-width: 900px;">
            <h5 class="section-title px-3">Contact Us</h5>
            <h1 class="mb-0">Contact For Any Query</h1>
        </div>
        <div class="row g-5 align-items-center">
            <div class="col-lg-4">
                <div class="bg-white rounded p-4">
                    <div class="text-center mb-4">
                        <i class="fa fa-map-marker-alt fa-3x text-primary"></i>
                        <h4 class="text-primary"><Address></Address></h4>
                        <p class="mb-0">{{ $settingData->business_address }}</p>
                    </div>
                    <div class="text-center mb-4">
                        <i class="fa fa-phone-alt fa-3x text-primary mb-3"></i>
                        <h4 class="text-primary">Mobile</h4>
                        <p class="mb-0">+{{ $settingData->mobile }}</p>
                        
                    </div>
                   
                    <div class="text-center">
                        <i class="fa fa-envelope-open fa-3x text-primary mb-3"></i>
                        <h4 class="text-primary">Email</h4>
                        <p class="mb-0">{{ $settingData->admin_email }}</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <h3 class="mb-2">Send us a message</h3>
                {!! $inner_pages->description !!}
                <form class="form w-100" id="pageForm" action="#" >
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" class="form-control border-0" id="name" placeholder="Your Name" id="name" name="name">
                                <label for="name">Your Name</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="email" class="form-control border-0" id="email" placeholder="Your Email" id="email" name="email">
                                <label for="email">Your Email</label>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" maxlength="10" class="form-control border-0" id="contact" placeholder="Your Mobile Number" id="contact" name="contact">
                                <label for="name">Your Mobile Number</label>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-floating">
                                <input type="text" class="form-control border-0" id="subject" placeholder="Subject" id="subject"name="subject" >
                                <label for="subject">Subject</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <textarea class="form-control border-0" placeholder="Leave a message here" id="message" id="message" name="message" style="height: 160px"></textarea>
                                <label for="message">Message</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <button type="button" id="form_submit" class="btn btn-primary w-100 py-3">
                                <span class="indicator-label" id="formSubmit">Send Message</span>
                                <span class="indicator-progress d-none">Please wait...
                                    <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                                </span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-12">
                <div class="rounded">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m12!1m8!1m3!1d113921.79974978426!2d75.7939911!3d26.8381634!3m2!1i1024!2i768!4f13.1!2m1!1s56%20SAINI%20COLONY%20FIRST%20Jaipur%20Rajasthan%20302015%20Jaipur%20Rajasthan%20302015!5e0!3m2!1sen!2sin!4v1742640557634!5m2!1sen!2sin" class="rounded w-100" 
                    style="height: 450px;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Contact End -->

    <script>
        let saveDataURL = "{{url('/contact-send/')}}";
        let returnURL = "{{url('/contact-us')}}";
    </script>
    <script src="{{ asset('public/js/pages/users/add-page.js') }}"></script>

@endsection