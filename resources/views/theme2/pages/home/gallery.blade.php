@if (!empty($galleryImages) && $galleryImages->isNotEmpty())
<div class="section">
    <div class="t2-head">
        <span class="t2-eyebrow"><i class="fas fa-book-open"></i> Gallery</span>
        <div class="title">Our Photo <span class="t2-acc">Gallery</span></div>
        <span class="divider"></span>
    </div>
    <div class="row mt-4 g-4">
        @foreach ($galleryImages as $image)
            <div class="col-md-4 col-6">
                <a href="{{ route('gallery.type') }}">
                    <img class="t2-gallery-img" src="{{ asset($image->file) }}" alt="{{ $image->title }}" loading="lazy">
                </a>
            </div>
        @endforeach
    </div>
    <div class="text-center mt-4">
        <a class="t2-btn-outline" href="{{ route('gallery.type') }}">View All Gallery <i class="fas fa-arrow-right"></i></a>
    </div>
</div>
@endif
