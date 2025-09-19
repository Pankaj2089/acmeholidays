
<!-- Footer Start -->
@php
$settingData = \App\Helpers\Helper::settings();
@endphp

<!-- Newsletter -->
@include('page-element.newsletter')

<div class="container-fluid footer py-5">
    <div class="container py-5">
        <div class="row g-5">
            <div class="col-md-6 col-lg-6 col-xl-3">
                <div class="footer-item d-flex flex-column">
                    <h4 class="mb-4 text-white">Get In Touch</h4>
                    <a><i class="fas fa-home me-2"></i> {{ $settingData->business_address  }}</a>
                    <a href="mailto:{{ $settingData->admin_email  }}"><i class="fas fa-envelope me-2"></i>  {{ $settingData->admin_email  }}</a>
                    <a href="tel:+{{ $settingData->mobile  }}"><i class="fas fa-phone me-2"></i>  +{{ $settingData->mobile  }}</a>
                    <div class="d-flex align-items-center">
                        <i class="fas fa-share fa-2x text-white me-2"></i>
                        <a class="btn-square btn btn-primary rounded-circle mx-1" href="{{ url('/'); }}"><i class="fab fa-facebook-f"></i></a>
                        <a class="btn-square btn btn-primary rounded-circle mx-1" href="{{ url('/'); }}"><i class="fab fa-twitter"></i></a>
                        <a class="btn-square btn btn-primary rounded-circle mx-1" href="{{ url('/'); }}"><i class="fab fa-instagram"></i></a>
                        <a class="btn-square btn btn-primary rounded-circle mx-1" href="{{ url('/'); }}"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-6 col-xl-3">
                <div class="footer-item d-flex flex-column">
                    <h4 class="mb-4 text-white">Company</h4>
                    <a href="{{ url('/about-us'); }}"><i class="fas fa-angle-right me-2"></i> About Us</a>
                    <a href="{{ url('/services'); }}"><i class="fas fa-angle-right me-2"></i> Services</a>
                    <a href="{{ url('/packages'); }}"><i class="fas fa-angle-right me-2"></i> Packages</a>
                    <a href="{{ url('/gallery'); }}"><i class="fas fa-angle-right me-2"></i> Gallery</a>
                    <a href="{{ url('/blog'); }}"><i class="fas fa-angle-right me-2"></i> Blog</a>
                </div>
            </div>
            <div class="col-md-6 col-lg-6 col-xl-3">
                <div class="footer-item d-flex flex-column">
                    <h4 class="mb-4 text-white">Support</h4>
                    <a href="{{ url('/contact-us'); }}"><i class="fas fa-angle-right me-2"></i> Contact Us</a>
                    <a href="{{ url('/page/privacy-policy'); }}"><i class="fas fa-angle-right me-2"></i> Privacy Policy</a>
                    <a href="{{ url('/page/terms-and-conditions'); }}"><i class="fas fa-angle-right me-2"></i> Terms and Conditions</a>
                </div>
            </div>
            <div class="col-md-6 col-lg-6 col-xl-3">
                <div class="footer-item">
                    <div class="row gy-3 gx-2 mb-4">
                        <div class="col-xl-6">
                            <form>
                                <div class="form-floating">
                                    <select class="form-select bg-dark border" id="select1">
                                        <option value="1">Arabic</option>
                                        <option value="2">German</option>
                                        <option value="3">Greek</option>
                                        <option value="3">New York</option>
                                    </select>
                                    <label for="select1">English</label>
                                </div>
                            </form>
                        </div>
                        <div class="col-xl-6">
                            <form>
                                <div class="form-floating">
                                    <select class="form-select bg-dark border" id="select1">
                                        <option value="1">USD</option>
                                        <option value="2">EUR</option>
                                        <option value="3">INR</option>
                                        <option value="3">GBP</option>
                                    </select>
                                    <label for="select1">$</label>
                                </div>
                            </form>
                        </div>
                    </div>
                    <h4 class="text-white mb-3">Payments</h4>
                    <div class="footer-bank-card">
                        <a href="{{ url('/'); }}" class="text-white me-2"><i class="fab fa-cc-amex fa-2x"></i></a>
                        <a href="{{ url('/'); }}" class="text-white me-2"><i class="fab fa-cc-visa fa-2x"></i></a>
                        <a href="{{ url('/'); }}" class="text-white me-2"><i class="fas fa-credit-card fa-2x"></i></a>
                        <a href="{{ url('/'); }}" class="text-white me-2"><i class="fab fa-cc-mastercard fa-2x"></i></a>
                        <a href="{{ url('/'); }}" class="text-white me-2"><i class="fab fa-cc-paypal fa-2x"></i></a>
                        <a href="{{ url('/'); }}" class="text-white"><i class="fab fa-cc-discover fa-2x"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Footer End -->

<!-- Copyright Start -->
<div class="container-fluid copyright text-body py-4">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-md-6 text-center text-md-end mb-md-0">
                <i class="fas fa-copyright me-2"></i><a class="text-white" href="{{ url('/'); }}">{{ $settingData->company_name  }}</a>, All right reserved.
            </div>
            <div class="col-md-6 text-center text-md-start">
                {{ $settingData->footer_content  }}
            </div>
        </div>
    </div>
</div>
<!-- Copyright End -->

<!-- Back to Top -->
<a href="{{ url('/'); }}" class="btn btn-primary btn-primary-outline-0 btn-md-square back-to-top"><i class="fa fa-arrow-up"></i></a>  
