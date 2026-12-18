@if ($facilities->isNotEmpty())
<div class="t2-facilities">
    <div class="row g-4">
        @foreach ($facilities as $i => $facility)
            <div class="col-md-4 col-lg-2 col-12">
                <a href="{{route('page',['id'=>$facility->id])}}" class="t2-fac-card">
                    <span class="t2-fac-num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    <img src="{{asset($facility->image)}}" alt="{{$facility->title}}">
                    <h5>{{$facility->title}}</h5>
                    <p>{{$facility->short_desc}}</p>
                </a>
            </div>
        @endforeach
    </div>
</div>
@endif
