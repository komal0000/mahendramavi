@if ($achievements->isNotEmpty())
<div class="section">
    <div class="t2-head">
        <span class="t2-eyebrow"><i class="fas fa-book-open"></i> Hall of Fame</span>
        <div class="title">Our <span class="t2-acc">Achievements</span></div>
        <span class="divider"></span>
    </div>
    <div class="row mt-4 g-4">
        @foreach ($achievements as $achievement)
            <div class="col-md-3 col-6 col-12">
                <a href="{{route('page',['id'=>$achievement->id])}}" class="block t2-card">
                    <div class="image">
                        <img class="w-100" src="{{ asset($achievement->image) }}" alt="">
                    </div>
                    <div class="block-desc px-3 py-3">
                        <h5>{{ $achievement->title }}</h5>
                        <p>{{ $achievement->short_desc }}</p>
                        <span class="span">View More <i class="fas fa-arrow-right"></i></span>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
    <div class="text-center mt-4">
        <a class="t2-btn-outline" href="{{ route('page.type', ['type' => 'ach']) }}">View All Achievements <i class="fas fa-arrow-right"></i></a>
    </div>
</div>
@endif
