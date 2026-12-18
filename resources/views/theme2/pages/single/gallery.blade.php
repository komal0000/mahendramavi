@extends('theme2.app')
@section('content')
    <div id="single-page">
        <div class="jumbo-holder">
            <div class="jumbo">
                <a class="link" href="/">Home</a>
                <a class="link" href="{{ route('gallery.type') }}">Gallery</a>
                <span class="link">{{ $type->name }}</span>
            </div>
        </div>
        <div class="content">
            <div class="container">
                <div class="t2-head">
                    <span class="t2-eyebrow"><i class="fas fa-book-open"></i> Gallery</span>
                    <div class="title">{{ $type->name }}</div>
                    <span class="divider"></span>
                </div>
                <div class="row mt-4 g-4" id="gallery">
                    @forelse ($images as $file)
                        <div class="col-md-4 col-6">
                            <img class="t2-gallery-img" data-fancybox="gallery" data-src="{{ asset($file->file) }}" src="{{ asset($file->thumb) }}" alt="">
                        </div>
                    @empty
                        <p class="text-center text-grey py-5" style="width:100%">No photos in this gallery yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    @includeIf('front.pages.single.gallery_full')
@endsection
