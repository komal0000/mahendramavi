<a href="{{ route('course.show', $course->slug) }}" class="block t2-card t2-course-card">
    <div class="image">
        <img class="w-100" src="{{ asset($course->image ?: 'theme2/img/course-placeholder.svg') }}" alt="{{ $course->title }}" loading="lazy">
        @if ($course->category)
            <span class="t2-course-cat"><i class="far fa-bookmark"></i> {{ $course->category->name }}</span>
        @elseif ($course->short_name)
            <span class="t2-course-cat"><i class="far fa-bookmark"></i> {{ $course->short_name }}</span>
        @endif
    </div>
    <div class="block-desc px-3 py-3">
        <div class="t2-course-meta">
            @if ($course->lessons)
                <span><i class="fas fa-book-open"></i> {{ $course->lessons }} Lessons</span>
            @endif
            @if ($course->rating)
                <span class="t2-course-rating">
                    @for ($i = 1; $i <= 5; $i++)
                        <i class="{{ $i <= round($course->rating) ? 'fas' : 'far' }} fa-star"></i>
                    @endfor
                    ({{ number_format($course->rating, 1) }}{{ $course->rating_count ? ', ' . $course->rating_count . ' reviews' : '' }})
                </span>
            @endif
        </div>
        @if ($course->instructor_name || $course->students_enrolled)
            <div class="t2-course-meta2">
                @if ($course->instructor_name)
                    <span><i class="fas fa-user-tie"></i> {{ $course->instructor_name }}</span>
                @endif
                @if ($course->students_enrolled)
                    <span><i class="fas fa-users"></i> {{ $course->students_enrolled }} Students</span>
                @endif
            </div>
        @endif
        <h5>{{ $course->title }}</h5>
        <p>{{ $course->short_desc }}</p>
        <div class="t2-course-foot">
            <span class="t2-course-foot-meta">
                @if ($course->seats)
                    <span><i class="fas fa-users"></i> {{ $course->seats }} Seats</span>
                @endif
                @if ($course->duration)
                    <span><i class="far fa-clock"></i> {{ $course->duration }}</span>
                @endif
            </span>
            @if ($course->fee)
                <span class="t2-course-fee">{{ $course->fee }}</span>
            @else
                <span class="span">View Course <i class="fas fa-arrow-right"></i></span>
            @endif
        </div>
    </div>
</a>
