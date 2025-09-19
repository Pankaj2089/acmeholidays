@php

$currentAction = request()->route()->getName();
$packages = \App\Helpers\Helper::packages(1000);
$pageData = \App\Helpers\Helper::pageData(11);
$packageID = isset($packageID) ? $packageID : 0;
@endphp

<div class="container-fluid booking py-5">
    <div class="container py-5">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <h5 class="section-booking-title pe-3">{{ $pageData->heading }}</h5>
                <h1 class="text-white mb-4">{{ $pageData->sub_heading }}</h1>
                <div class="text-white">{!! $pageData->description !!}</div>
            </div>
            <div class="col-lg-6">
                <h1 class="text-white mb-3">Book A Tour Deals</h1>
                <p class="text-white mb-4">Get <span class="text-warning">10% Off</span> On Your First Adventure Trip With Travela. Get More Deal Offers Here.</p>
                <form class="form w-100" id="pageForm2" action="#" >
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" class="form-control bg-white border-0" id="name"  name="name" placeholder="Your Name">
                                <label for="name">Your Name</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="email" class="form-control bg-white border-0" id="email" name="email" placeholder="Your Email">
                                <label for="email">Your Email</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="tel" maxlength="10" class="form-control bg-white border-0" id="mobile" name="mobile" placeholder="Your Mobile Number">
                                <label for="name">Mobile number</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <select class="form-select bg-white border-0" id="package_id" name="package_id">
                                    
                                    <option value="">Select</option>
                                    @foreach ($packages as $package)
                                    <option value="{{ $package->id }}" {{ $packageID  == $package->id ?'selected':''  }}>{{ $package->title }}</option>
                                    @endforeach
                                    

                                </select>
                                <label for="select1">Destination</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <select class="form-select bg-white border-0" id="number_of_person" name="number_of_person">
                                    <option value="1" selected>Persons 1</option>
                                    <option value="2">Persons 2</option>
                                    <option value="3">Persons 3</option>
                                    <option value="4">Persons 4</option>
                                    <option value="5">Persons 5</option>
                                    <option value="6">Persons 6</option>
                                </select>
                                <label for="SelectPerson">Persons</label>
                            </div>
                        </div>
                        
                        <div class="col-12">
                            <div class="form-floating">
                                <textarea class="form-control bg-white border-0" placeholder="Special Request" id="message" name="message" style="height: 100px"></textarea>
                                <label for="message">Special Request</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <button type="button" id="form_submits" class="btn btn-primary w-100 py-3">
                                <span class="indicator-label" id="formSubmit">Book Now</span>
                                <span class="indicator-progress d-none">Please wait...
                                    <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                                </span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Contact End -->

<script>
    let saveDataURL = "{{url('/save-booking/')}}";
    let returnURL = "{{url('/')}}";
</script>
<script src="{{ asset('public/js/pages/users/booking-page.js') }}"></script>