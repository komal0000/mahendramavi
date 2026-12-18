@extends('theme2.app')
@section('content')
    <div id="single-page">
        <div class="jumbo-holder">
            <div class="jumbo">
                <a class="link" href="/">Home</a>
                <span class="link">Courses</span>
            </div>
        </div>
        <div class="content">
            <div class="container">
                <div class="t2-head">
                    <span class="t2-eyebrow"><i class="fas fa-book-open"></i> Our Classes</span>
                    <div class="title">Classes We <span class="t2-acc">Offer</span></div>
                    <span class="divider"></span>
                    <div class="desc">From Grade 1 foundations to Grade 10 SEE preparation — one school, three levels.</div>
                </div>

                @if ($categories->isNotEmpty())
                    <div class="t2-batch-filter">
                        <a href="{{ route('courses') }}" class="t2-batch-chip {{ empty($selected) ? 'active' : '' }}">All Classes</a>
                        @foreach ($categories as $category)
                            <a href="{{ route('courses', ['category' => $category->slug]) }}" class="t2-batch-chip {{ $selected === $category->slug ? 'active' : '' }}">{{ $category->name }}</a>
                        @endforeach
                    </div>
                @endif

                <div class="row mt-4 g-4">
                    @forelse ($courses as $course)
                        <div class="col-md-4 col-12">
                            @include('theme2.pages.courses._card', ['course' => $course])
                        </div>
                    @empty
                        <p class="text-center text-grey py-5" style="width:100%">No classes found in this category yet.</p>
                    @endforelse
                </div>

                <div class="mt-4 d-flex justify-content-center t2-pagination-wrap">
                    {{ $courses->links() }}
                </div>

                @include('theme2.pages.teachers_preview')
            </div>
        </div>
    </div>
@endsection
