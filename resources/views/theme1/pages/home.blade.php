@extends('theme1.app')
@section('content')
<div id="home-page">
        <div>
            @includeIf('front.cache.home.slider')
        </div>
        {{-- Facilities (Library / Labs / Classroom / Hostel ...) --}}
        @includeIf('theme1.pages.home.why')
        {{-- About Us --}}
        @includeIf('theme1.pages.home.about')
        {{-- Message from the Principal --}}
        @includeIf('theme1.pages.home.principal')
        {{-- Courses --}}
        @includeIf('theme1.pages.home.program')
        {{-- Teachers --}}
        @includeIf('theme1.pages.home.teachers')
        {{-- Latest Notices (pre-rendered cache, refreshed from admin) --}}
        @includeIf('front.cache.home.notice')
        {{-- Upcoming Events --}}
        @includeIf('theme1.pages.home.event')
        {{-- Achievements --}}
        @includeIf('theme1.pages.home.achievement')
        {{-- Latest News --}}
        @includeIf('theme1.pages.home.news')
    </div>
    @includeIf('front.cache.popup')
@endsection
@section('script')
    
@endsection
