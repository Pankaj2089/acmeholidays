@extends('layout.default')
    @section('content')
    @if(isset($inner_pages->id))
    @section('title',strip_tags($inner_pages->seo_title))
    @section('description',strip_tags($inner_pages->seo_description))
    @section('keywords',strip_tags($inner_pages->seo_keyword))
    @section('robots',strip_tags($inner_pages->robot_tags))
@endif

<!-- About Us -->
@include('page-element.aboutus')

<!-- Services -->
@include('page-element.services')

<!-- Explore Tour Start -->
<div class="container-fluid ExploreTour py-5">
    <div class="container py-5">
        <div class="mx-auto text-center mb-5" style="max-width: 900px;">
            <h5 class="section-title px-3">{{ $exploreData->title }}</h5>
            <h1 class="mb-4">{{ $exploreData->heading }}</h1>
            {!! $exploreData->description !!}
        </div>
        <div class="tab-class text-center">
            <div class="tab-content">
                <div id="NationalTab-1" class="tab-pane fade show p-0 active">
                    <div class="row g-4">
                        @foreach ($tours as $tour)
                        
                        <div class="col-md-6 col-lg-4">
                            <div class="national-item">
                                <img src="{{ asset('public/img/explore_tours/'.$tour->image) }}" class="img-fluid w-100 rounded" alt="Image">
                                <div class="national-content">
                                    <div class="national-info">
                                        <h5 class="text-white text-uppercase mb-2">{{ $tour->title }}</h5>
                                    </div>
                                </div>
                                <div class="national-plus-icon">
                                    <a class="my-auto"><i class="fas fa-link fa-2x text-white"></i></a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                
            </div>
        </div>
    </div>
</div>
<!-- Explore Tour Start -->


<!-- Packages -->
@include('page-element.packages')

<!-- Gallery -->
@include('page-element.gallery')

<!-- Tour Booking Start -->
@include('page-element.booking_form')
<!-- Tour Booking End -->

<!-- Blog -->
@include('page-element.blogs')
<!-- Testimonial -->
@include('page-element.testimonial')


<script>
    let saveDataURL = "{{url('/contact-send/')}}";
    let returnURL = "{{url('/')}}";
</script>
<script src="{{ asset('public/js/pages/users/add-page.js') }}"></script>

@endsection