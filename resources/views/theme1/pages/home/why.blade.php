@if ($facilities->isNotEmpty())
<div class="why">
    <div class="facilities">
        <div class="row">
            @foreach ($facilities as $facility)
                
                <div class="col-md-4">
                    <a  href="{{route('page',['id'=>$facility->id])}}" class="facility">
                        <img src="{{asset($facility->image)}}" alt="">
                        <h5>{{$facility->title}}</h5>
                        <p>{{$facility->short_desc}}</p>
                    </a>
                </div>
            @endforeach
            

        </div>
    </div>

</div>
@endif