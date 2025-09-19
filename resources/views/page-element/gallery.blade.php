
<!-- Footer Start -->
@php
$pageData = \App\Helpers\Helper::pageData(3);
$currentAction = request()->route()->getName();
$limit = 12;
if($currentAction == 'gallery'){ $limit = 1000;}
$galleries = \App\Helpers\Helper::getGallery($limit);
@endphp
<!-- Gallery Start -->
<div class="container-fluid gallery py-5 my-5">
    <div class="mx-auto text-center mb-5" style="max-width: 900px;">
        <h5 class="section-title px-3">{{ $pageData->title }}</h5>
        <h1 class="mb-4">{{ $pageData->heading }}</h1>
        {!! $pageData->description !!}
    </div>
    <div class="tab-class text-center">
        
        <div class="tab-content">
            <div id="GalleryTab-1" class="tab-pane fade show p-0 active">
                <div class="row g-2">
                    @foreach ($galleries as $key => $gallery)
                    <div class="col-sm-6 col-md-6 col-lg-4 col-xl-2">
                        <div class="gallery-item h-100">
                            <img src="{{ asset('public/assets/images/admin/gallery/'.$gallery->image) }}" class="img-fluid w-100 h-100 rounded" alt="Image">
                            <div class="gallery-content">
                                <div class="gallery-info">
                                    <h5 class="text-white text-uppercase mb-2">Acme Holidays</h5>
                                </div>
                            </div>
                            <div class="gallery-plus-icon">
                                <a href="{{ asset('public/assets/images/admin/gallery/'.$gallery->image) }}" data-lightbox="gallery-1" class="my-auto"><i class="fas fa-plus fa-2x text-white"></i></a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                    
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Gallery End -->