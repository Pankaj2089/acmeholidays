
<!-- Footer Start -->
@php
$pageData = \App\Helpers\Helper::pageData(4);
$limit = 3;
$currentAction = request()->route()->getName();
if($currentAction == 'blog'){ $limit = 1000;}
$blogs = \App\Helpers\Helper::getBlogs($limit);
@endphp

<!-- Blog Start -->
<div class="container-fluid blog py-5">
    <div class="container py-5">
        <div class="mx-auto text-center mb-5" style="max-width: 900px;">
            <h5 class="section-title px-3">{{ $pageData->title  }}</h5>
            <h1 class="mb-4">{!! $pageData->heading !!}</h1>
            {!! $pageData->description !!}
        </div>
        <div class="row g-4 justify-content-center">
            @foreach ($blogs as $blog)
            <div class="col-lg-4 col-md-6">
                <div class="blog-item">
                    <div class="blog-img">
                        <div class="blog-img-inner">
                            <img class="img-fluid w-100 rounded-top" src="{{ asset('public/admin/images/teams/'.$blog->image) }}" alt="Image">
                            <div class="blog-icon">
                                <a href="{{ url('/blog/'.$blog->slug) }}" class="my-auto"><i class="fas fa-link fa-2x text-white"></i></a>
                            </div>
                        </div>
                        <div class="blog-info d-flex align-items-center border border-start-0 border-end-0">
                            <small class="flex-fill text-center border-end py-2"><i class="fa fa-calendar-alt text-primary me-2"></i>{{ date('d M Y', strtotime($blog->post_date)) }}</small>
                            <a href="{{ url('/blog/'.$blog->slug) }}" class="btn-hover flex-fill text-center text-white border-end py-2"><i class="fa fa-thumbs-up text-primary me-2"></i>{{ $blog->total_likes }}</a>
                            <a href="{{ url('/blog/'.$blog->slug) }}" class="btn-hover flex-fill text-center text-white py-2"><i class="fa fa-comments text-primary me-2"></i>{{ $blog->total_comments }}</a>
                        </div>
                    </div>
                    <div class="blog-content border border-top-0 rounded-bottom p-4">
                        <p class="mb-3">Posted By: {{ $blog->posted_by }} </p>
                        <a href="{{ url('/blog/'.$blog->slug) }}" class="h4">{{ $blog->title }}</a>
                        <p class="my-3">{{ $blog->short_description }}</p>
                        <a href="{{ url('/blog/'.$blog->slug) }}" class="btn btn-primary rounded-pill py-2 px-4">Read More</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
<!-- Blog End -->