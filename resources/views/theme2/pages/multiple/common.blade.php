@extends('theme2.app')
@section('content')
    <div id="single-page">
        <div class="jumbo-holder">
            <div class="jumbo">
                <a class="link" href="/">Home</a>
                <span class="link">{{ $pageType[1] }}</span>
            </div>
        </div>
        <div class="content">
            <div class="container">
                <div class="t2-head">
                    <span class="t2-eyebrow"><i class="fas fa-book-open"></i> {{ $pageType[0] }}</span>
                    <div class="title">{{ $pageType[1] }}</div>
                    <span class="divider"></span>
                </div>
                @forelse ($data as $page)
                    <div class="t2-row-card">
                        <a href="{{ route('page', ['id' => $page->id]) }}" class="t2-row-img">
                            <img src="{{ asset($page->image) }}" alt="">
                        </a>
                        <div class="t2-row-body">
                            <div class="title">{{ $page->title }}</div>
                            <div class="desc">{{ $page->short_desc }}</div>
                            <a class="t2-join-btn" href="{{ route('page', ['id' => $page->id]) }}">View Detail <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-grey py-5">Nothing here yet — please check back soon.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
