
<!-- Footer Start -->
@php
    $services = \App\Helpers\Helper::services();
@endphp
<!-- Services Start -->
<div class="container-fluid bg-light service py-5">
    <div class="container py-5">
        <div class="mx-auto text-center mb-5" style="max-width: 900px;">
            <h5 class="section-title px-3">Searvices</h5>
            <h1 class="mb-0">Our Services</h1>
        </div>

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="row g-4">
                    @foreach ($services as $key => $service)
                        <div class="col-12">
                            <div class="service-content-inner d-flex align-items-center bg-white border border-primary rounded p-4 pe-0" style="height: 270px; overflow:hidden">
                                @if($key > 3)
                                    <div class="service-icon p-4">
                                        <i class="fa fa-{{ $service->icon }} fa-4x text-primary"></i>
                                    </div>
                                @endif
                                <div class="service-content {{ $key <= 3 ? 'text-end' :'' }} ">
                                    <h5 class="mb-4">{{ $service->title }}</h5>
                                    {!! $service->description !!}
                                </div>
                                @if($key <= 3)
                                    <div class="service-icon p-4">
                                        <i class="fa fa-{{ $service->icon }} fa-4x text-primary"></i>
                                    </div>
                                @endif
                            </div>
                        </div>
                        @if($key == 3)
                        
                            </div>
                        </div>
                            <div class="col-lg-6">
                        <div class="row g-4">
                        @endif
                    @endforeach

                </div>
            </div>
            
            @php
                $currentAction = request()->route()->getName();
            @endphp 
            @if ($currentAction != 'services')
            <div class="col-12">
                <div class="text-center">
                    <a class="btn btn-primary rounded-pill py-3 px-5 mt-2" href="{{ url('/services') }}">Service More</a>
                </div>
            </div>
            @endif
        </div>

    </div>
</div>
<!-- Services End -->