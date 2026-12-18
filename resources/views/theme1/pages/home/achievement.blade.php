@if ($achievements->isNotEmpty())
<div class="section text-center bg-grey">
    <div class="title">Achievements</div>
    <span class="divider"></span>
    <br>
    <div class="row mt-5">
        @foreach ($achievements as $achievement)
            <div class="col-md-3 col-12 mb-5">
                <a href="{{route('page',['id'=>$achievement->id])}}" class="block">
                    <div class="image">
                        <img class="w-100" src="{{ asset($achievement->image) }}" alt="">
                    </div>
                    <div class="block-desc px-3 py-3">
                        <h5>{{ $achievement->title }}</h5>
                        <p>{{ $achievement->short_desc }}</p>
                        <span class="span">View More <i class="fas fa-arrow-circle-right"></i></span>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
    <a href="{{ route('page.type', ['type' => 'ach']) }}">View All Achievements <i class="fas fa-arrow-circle-right"></i></a>
</div>
@endif
