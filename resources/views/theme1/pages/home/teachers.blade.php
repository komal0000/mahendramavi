@if ($teachers->isNotEmpty())
<div class="section text-center">
    <div class="title">Our Teachers</div>
    <span class="divider"></span>
    <br>
    <div class="desc">Dedicated faculty committed to quality, student-centred education.</div>
    <div class="row mt-5">
        @foreach ($teachers as $teacher)
            <div class="col-md-3 col-12 mb-5">
                <a href="{{route('team.single',['id'=>$teacher->id])}}" class="block">
                    <div class="image">
                        <img class="w-100" src="{{ asset($teacher->image ?: 'admin/img/user.svg') }}" alt="">
                    </div>
                    <div class="block-desc px-3 py-3 text-center">
                        <h5>{{ $teacher->name }}</h5>
                        <p>{{ $teacher->designation }}</p>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
    <a href="{{ route('team.type') }}">View All Teachers <i class="fas fa-arrow-circle-right"></i></a>
</div>
@endif
