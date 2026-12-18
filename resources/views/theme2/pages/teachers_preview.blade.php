@if (!empty($teamPreview) && $teamPreview->isNotEmpty())
    <div class="t2-team-preview">
        <div class="t2-head">
            <span class="t2-eyebrow"><i class="fas fa-book-open"></i> Faculty</span>
            <div class="title">Our <span class="t2-acc">Teachers</span></div>
            <span class="divider"></span>
            <div class="desc">Dedicated faculty committed to quality, student-centred education.</div>
        </div>
        <div class="row mt-4 g-4 justify-content-center">
            @foreach ($teamPreview as $teacher)
                <div class="col-md-3 col-6 col-12">
                    <a href="{{ route('team.single', ['id' => $teacher->id]) }}" class="t2-teacher-card">
                        <div class="t2-teacher-photo">
                            <img src="{{ asset($teacher->image ?: 'admin/img/user.svg') }}" alt="">
                            <span class="t2-teacher-share" aria-hidden="true"><i class="fas fa-share-alt"></i></span>
                        </div>
                        <h5>{{ $teacher->name }}</h5>
                        <p>{{ $teacher->designation }}</p>
                    </a>
                </div>
            @endforeach
        </div>
        <div class="text-center mt-4">
            <a class="t2-btn-outline" href="{{ route('team.type') }}">View All Teachers <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
@endif
