@extends('theme2.app')
@section('content')
<div id="home-page">
        <div>
            @includeIf('front.cache.home.slider')
        </div>
        {{-- Features / Facilities overlapping the hero --}}
        @includeIf('theme2.pages.home.why')
        {{-- About Us --}}
        @includeIf('theme2.pages.home.about')
        {{-- Counters --}}
        @includeIf('theme2.pages.home.stats')
        {{-- Courses/Classes showcase intentionally not shown on homepage for this school --}}
        {{-- Message from the Principal (why-choose-us dark section) --}}
        @includeIf('theme2.pages.home.principal')
        {{-- Teachers --}}
        @includeIf('theme2.pages.home.teachers')
        {{-- Photo gallery --}}
        @includeIf('theme2.pages.home.gallery')
        {{-- Latest Notices --}}
        @includeIf('theme2.pages.home.notice')
        {{-- Upcoming Events --}}
        @includeIf('theme2.pages.home.event')
        {{-- Achievements --}}
        @includeIf('theme2.pages.home.achievement')
        {{-- Alumni success stories --}}
        @includeIf('theme2.pages.home.alumni')
        {{-- Latest News --}}
        @includeIf('theme2.pages.home.news')
        {{-- Admissions CTA --}}
        @includeIf('theme2.pages.home.cta')
    </div>
    @includeIf('front.cache.popup')
@endsection
@section('script')

@endsection
