@if ($programs->isNotEmpty())
<div class="section bg-grey text-center">
    <div class="title">Our Courses</div>
    <span class="divider"></span>
    <br>
    <div class="desc">{{ $setting->program }}</div>
    <div class="row mt-5">
        @foreach ($programs as $program)
            <div class="col-md-4 col-12 mb-5">
                <a href="{{route('page',['id'=>$program->id])}}" class="block ">
                    <div class="image">
                        <img class="w-100" src="{{ asset($program->image) }}" alt="">
                    </div>
                    <div class="block-desc px-3 py-3">
                        <h5>{{ $program->title }}</h5>
                        <p>
                            {{ $program->short_desc }}
                        </p>
                        <span class="span">View More <i class="fas fa-arrow-circle-right"></i></span>

                    </div>
                </a>
            </div>
        @endforeach

    </div>
</div>
@endif
