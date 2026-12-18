@extends('theme2.app')
@section('content')
    <div id="single-page">
        <div class="jumbo-holder">
            <div class="jumbo">
                <a class="link" href="/">Home</a>
                <a class="link" href="{{ route('courses') }}">Courses</a>
                <span class="link">{{ $course->title }}</span>
            </div>
        </div>
        <div class="content">
            <div class="container">
                <div class="row g-4">
                    <div class="col-md-8">
                        <div class="t2-head t2-head-left" style="margin-bottom:14px">
                            <span class="t2-eyebrow"><i class="fas fa-book-open"></i> {{ $course->category->name ?? 'Course' }}</span>
                            <div class="title" style="font-size:36px">{{ $course->title }}</div>
                            <span class="divider"></span>
                        </div>

                        @if ($course->image)
                            <img class="t2-detail-img" src="{{ asset($course->image) }}" alt="{{ $course->title }}">
                        @endif

                        <div class="row g-3 mt-3">
                            @if ($course->duration)
                                <div class="col-md-3 col-6">
                                    <div class="t2-meta-box">
                                        <i class="far fa-clock"></i>
                                        <strong>{{ $course->duration }}</strong>
                                        <small>Duration</small>
                                    </div>
                                </div>
                            @endif
                            @if ($course->lessons)
                                <div class="col-md-3 col-6">
                                    <div class="t2-meta-box">
                                        <i class="fas fa-book-open"></i>
                                        <strong>{{ $course->lessons }} Lessons</strong>
                                        <small>Course Content</small>
                                    </div>
                                </div>
                            @endif
                            @if ($course->seats)
                                <div class="col-md-3 col-6">
                                    <div class="t2-meta-box">
                                        <i class="fas fa-users"></i>
                                        <strong>{{ $course->seats }} Seats</strong>
                                        <small>Available Seats</small>
                                    </div>
                                </div>
                            @endif
                            @if ($course->rating)
                                <div class="col-md-3 col-6">
                                    <div class="t2-meta-box">
                                        <i class="fas fa-star"></i>
                                        <strong>{{ number_format($course->rating, 1) }} / 5</strong>
                                        <small>{{ $course->rating_count }} Reviews</small>
                                    </div>
                                </div>
                            @endif
                            @if ($course->fee)
                                <div class="col-md-3 col-6">
                                    <div class="t2-meta-box">
                                        <i class="fas fa-wallet"></i>
                                        <strong>{{ $course->fee }}</strong>
                                        <small>Course Fee</small>
                                    </div>
                                </div>
                            @endif
                        </div>

                        @if (!empty($course->short_desc))
                            <div class="t2-callout mt-4">{{ $course->short_desc }}</div>
                        @endif

                        @if (!empty($course->description))
                            <div class="desc mt-3">
                                {!! $course->description !!}
                            </div>
                        @endif

                        @if ($course->fee)
                            <div class="mt-4">
                                <span class="t2-join-btn" style="cursor:default"><i class="fas fa-wallet"></i> Fee: {{ $course->fee }}</span>
                            </div>
                        @endif

                        @php
                            $features = collect([
                                ['icon' => 'fa-book-open', 'label' => 'Lectures', 'value' => $course->lessons],
                                ['icon' => 'fa-pencil-alt', 'label' => 'Quizzes', 'value' => $course->quizzes],
                                ['icon' => 'far fa-clock', 'label' => 'Duration', 'value' => $course->duration],
                                ['icon' => 'fas fa-globe', 'label' => 'Language', 'value' => $course->language],
                                ['icon' => 'fas fa-signal', 'label' => 'Skill Level', 'value' => $course->skill_level],
                                ['icon' => 'fas fa-map-marker-alt', 'label' => 'Location', 'value' => $course->location],
                                ['icon' => 'fas fa-users', 'label' => 'Students', 'value' => $course->students_enrolled],
                                ['icon' => 'fas fa-graduation-cap', 'label' => 'Certificate', 'value' => $course->has_certificate ? 'Yes' : null],
                                ['icon' => 'far fa-check-circle', 'label' => 'Assessments', 'value' => $course->has_assessments ? 'Yes' : null],
                            ])->filter(fn ($f) => $f['value'] !== null && $f['value'] !== '');
                        @endphp
                        @if ($features->isNotEmpty())
                            <div class="t2-course-sec mt-4">
                                <div class="t2-course-sec-title">Course Features</div>
                                <div class="t2-feature-list">
                                    @foreach ($features as $feature)
                                        <div class="t2-feature-row">
                                            <span><i class="{{ $feature['icon'] }}"></i> {{ $feature['label'] }}</span>
                                            <strong>{{ $feature['value'] }}</strong>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="col-md-4 pt-4">
                        <div class="t2-course-info-card">
                            <div class="t2-course-info-title">Course Info</div>
                            @if ($course->instructor_name)
                                <div class="t2-info-row">
                                    @if ($course->instructor_photo)
                                        <img class="t2-info-avatar" src="{{ asset($course->instructor_photo) }}" alt="">
                                    @else
                                        <span class="t2-info-icon-sm"><i class="fas fa-user-tie"></i></span>
                                    @endif
                                    <div>
                                        <small>Teacher</small>
                                        <strong>{{ $course->instructor_name }}</strong>
                                    </div>
                                </div>
                            @endif
                            @if ($course->category)
                                <div class="t2-info-row">
                                    <span class="t2-info-icon-sm"><i class="fas fa-bolt"></i></span>
                                    <div>
                                        <small>Category</small>
                                        <strong>{{ $course->category->name }}</strong>
                                    </div>
                                </div>
                            @endif
                            @if ($course->students_enrolled)
                                <div class="t2-info-row">
                                    <span class="t2-info-icon-sm"><i class="fas fa-users"></i></span>
                                    <div>
                                        <small>Enrolled</small>
                                        <strong>{{ $course->students_enrolled }} Students</strong>
                                    </div>
                                </div>
                            @endif
                            @if ($course->duration)
                                <div class="t2-info-row">
                                    <span class="t2-info-icon-sm"><i class="far fa-clock"></i></span>
                                    <div>
                                        <small>Course Time</small>
                                        <strong>{{ $course->duration }}</strong>
                                    </div>
                                </div>
                            @endif
                            @if ($course->fee)
                                <div class="t2-info-row">
                                    <span class="t2-info-icon-sm"><i class="fas fa-wallet"></i></span>
                                    <div>
                                        <small>Course Fees</small>
                                        <strong>{{ $course->fee }}</strong>
                                    </div>
                                </div>
                            @endif
                            <a class="t2-apply w-100 justify-content-center mt-3" href="{{ route('contact') }}"><i class="fas fa-pen"></i> Enroll Now</a>
                        </div>

                        <div class="other mt-4">
                            <div class="title">Other Courses</div>
                            <span class="divider"></span>
                            @foreach ($others as $other)
                                <a href="{{ route('course.show', $other->slug) }}" class="item shadow mb-3">
                                    <div class="d-flex align-items-center gap-3 p-2">
                                        <img src="{{ asset($other->image) }}" alt="" style="width:64px;height:64px;object-fit:cover;border-radius:14px;">
                                        <div>
                                            <div class="fw-bold text-blue">{{ $other->title }}</div>
                                            <small class="text-grey">{{ $other->category->name ?? $other->short_name ?? '' }}@if ($other->fee) · {{ $other->fee }}@endif</small>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
