@if (!empty($courses) && $courses->isNotEmpty())
<div class="section">
    <div class="t2-head">
        <span class="t2-eyebrow"><i class="fas fa-book-open"></i> Academics</span>
        <div class="title">Classes We <span class="t2-acc">Offer</span></div>
        <span class="divider"></span>
        @if (!empty($setting->program))<div class="desc">{{ $setting->program }}</div>@endif
    </div>
    <div class="row mt-4 g-4 justify-content-center">
        @foreach ($courses as $course)
            <div class="col-md-4 col-12">
                @include('theme2.pages.courses._card', ['course' => $course])
            </div>
        @endforeach
    </div>
    <div class="text-center mt-4">
        <a class="t2-btn-outline" href="{{ route('courses') }}">View All Classes <i class="fas fa-arrow-right"></i></a>
    </div>
</div>
@endif
