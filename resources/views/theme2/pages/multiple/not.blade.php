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
                    <span class="t2-eyebrow"><i class="fas fa-book-open"></i> Notice Board</span>
                    <div class="title">Latest <span class="t2-acc">Notices</span></div>
                    <span class="divider"></span>
                    <div class="desc">Recent updates and announcements from the school.</div>
                </div>
                <div class="t2-notice-list">
                    @forelse ($data as $page)
                        <div class="t2-notice-row">
                            <span class="t2-notice-date">
                                <strong>{{ $page->created_at->format('d') }}</strong>
                                <small>{{ $page->created_at->format('M Y') }}</small>
                            </span>
                            <a class="t2-notice-title" href="{{ route('page', ['id' => $page->id]) }}">{{ $page->title }}</a>
                            <span class="t2-notice-actions">
                                <a href="{{ route('page', ['id' => $page->id]) }}"><i class="fas fa-eye"></i> View Notice</a>
                                @foreach ($page->files as $file)
                                    <a target="_blank" href="{{ asset($file->file) }}"><i class="fas fa-download"></i> {{ $file->title }}</a>
                                @endforeach
                            </span>
                        </div>
                    @empty
                        <p class="text-center text-grey py-5">No notices yet — please check back soon.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
