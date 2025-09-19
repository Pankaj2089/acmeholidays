
<!-- Footer Start -->
@php
$testimonials = \App\Helpers\Helper::getTestimonials(4);
@endphp

<!-- Testimonial Start -->
<div class="container-fluid testimonial py-5">
    <div class="container py-5">
        <div class="mx-auto text-center mb-5" style="max-width: 900px;">
            <h5 class="section-title px-3">Testimonial</h5>
            <h1 class="mb-0">Our Clients Say!!!</h1>
        </div>
        <div class="testimonial-carousel owl-carousel">
            @foreach ($testimonials as $testimonial)
                <div class="testimonial-item text-center rounded pb-4">
                    <div class="testimonial-comment bg-light rounded p-4">
                        <p class="text-center mb-5">{{ $testimonial->description }}
                        </p>
                    </div>
                    <div class="testimonial-img p-1">
                        <img src="{{ asset('public/admin/images/teams/'.$testimonial->user_profile) }}" class="img-fluid rounded-circle" alt="Image">
                    </div>
                    <div style="margin-top: -35px;">
                        <h5 class="mb-0">{{ $testimonial->user_name }}</h5>
                        <p class="mb-0">{{ $testimonial->designation }}</p>
                        @if ($testimonial->rating > 0)
                            <div class="d-flex justify-content-center">
                                @if ($testimonial->rating >= 0) <i class="fas fa-star text-primary"></i> @endif
                                @if ($testimonial->rating >= 2) <i class="fas fa-star text-primary"></i> @endif
                                @if ($testimonial->rating >= 3) <i class="fas fa-star text-primary"></i> @endif
                                @if ($testimonial->rating >= 4) <i class="fas fa-star text-primary"></i> @endif
                                @if ($testimonial->rating >= 5) <i class="fas fa-star text-primary"></i> @endif
                            </div>
                        @endif

                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
<!-- Testimonial End -->