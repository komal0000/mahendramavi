@extends('theme2.app')
@section('content')
    <div id="single-page">
        <div class="jumbo-holder">
            <div class="jumbo">
                <a class="link" href="/">Home</a>
                <span class="link">Gallery</span>
            </div>
        </div>
        <div class="content">
            <div class="container">
                <div class="t2-head">
                    <span class="t2-eyebrow"><i class="fas fa-book-open"></i> Gallery</span>
                    <div class="title">Our Photo <span class="t2-acc">Gallery</span></div>
                    <span class="divider"></span>
                </div>
                <div class="row mt-4 g-4">
                    @forelse ($gallaries as $gallery)
                        <div class="col-md-4 col-6">
                            <a href="{{ route('gallery', ['id' => $gallery->id]) }}" class="t2-gallery-card">
                                <img src="{{ asset($gallery->icon) }}" class="w-100" alt="{{ $gallery->name }}">
                                <span class="t2-gallery-name">{{ $gallery->name }}</span>
                            </a>
                        </div>
                    @empty
                        <p class="text-center text-grey py-5" style="width:100%">Gallery photos will be added soon.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
