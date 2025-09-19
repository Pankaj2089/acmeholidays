
@php
$currentAction = request()->route()->getName();
$limit = 6;
if($currentAction == 'packages'){ $limit = 1000;}
$packages = \App\Helpers\Helper::packages($limit);
@endphp
<!-- Packages Start -->
<div class="container-fluid packages py-5">
    <div class="container py-5">
        <div class="mx-auto text-center mb-5" style="max-width: 900px;">
            <h5 class="section-title px-3">Packages</h5>
            <h1 class="mb-0">Awesome Packages</h1>
        </div>
        <div class="packages-carousel owl-carousel">
            @foreach ($packages as $package)
            <div class="packages-item">
                <div class="packages-img">
                    <img src="{{ asset('public/img/products/'.$package->banner) }}" class="img-fluid w-100 rounded-top" alt="Image">
                    <div class="packages-info d-flex border border-start-0 border-end-0 position-absolute" style="width: 100%; bottom: 0; left: 0; z-index: 5;">
                        <small class="flex-fill text-center border-end py-2"><i class="fa fa-map-marker-alt me-2"></i>{{ $package->title }}</small>
                        <small class="flex-fill text-center border-end py-2"><i class="fa fa-calendar-alt me-2"></i>{{ $package->no_of_days }} days</small>
                        <small class="flex-fill text-center py-2"><i class="fa fa-user me-2"></i>{{ $package->total_person }} Person</small>
                    </div>
                    <div class="packages-price py-2 px-4">₹{{ $package->price }}</div>
                </div>
                <div class="packages-content bg-light">
                    <div class="p-4 pb-0">
                        <h5 class="mb-0">{{ $package->location }}</h5>
                        <small class="text-uppercase">{{ $package->sub_heading }}</small>
                        <div class="mb-3">
                            <small class="fa fa-star text-primary"></small>
                            <small class="fa fa-star text-primary"></small>
                            <small class="fa fa-star text-primary"></small>
                            <small class="fa fa-star text-primary"></small>
                            <small class="fa fa-star text-primary"></small>
                        </div>
                        <p class="mb-4">{{ substr($package->short_description,0,80) }}</p>
                    </div>
                    <div class="row bg-primary rounded-bottom mx-0">
                        <div class="col-12 text-start px-0 text-center">
                            <a href="{{ url('/package/'.$package->slug) }}" class="btn-hover btn text-white py-2 px-4">Read More</a>
                        </div>
                        <div class="col-6 text-end px-0 d-none">
                            <a href="#" class="btn-hover btn text-white py-2 px-4">Book Now</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
<!-- Packages End -->