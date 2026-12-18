@if ($news->isNotEmpty())
<div class="section text-center bg-grey">
    <div class="title">Latest News</div>
    <span class="divider"></span>
    <br>
    <div class="desc">{{$setting->news}}</div>
    <div class="row mt-5">
        @foreach ($news as $singleNews)
                    
        <div class="col-md-4 col-12 mb-5">
            <a class="block " href="{{route('page',['id'=>$singleNews->id])}}">
                <div class="image">

                    <img src="{{asset($singleNews->image)}}"
                    alt="">
                </div>
                <div class="block-desc">
                    <div class="d-flex justify-content-between ">
                        <div class="date">
                            {{$singleNews->created_at->format('jS')}} 
                            <span class="span">{{$singleNews->created_at->format('M, y')}}</span>
                        </div>
                        <div>By: Admin</div>
                    </div>
                    <h5>{{$singleNews->title}}</h5>
                    <p>
                       {{$singleNews->short_desc}}
                    </p>
                    <span class="span">View More <i class="fas fa-arrow-circle-right"></i></span>


                </div>
            </a>
        </div>
        @endforeach
     
    </div>
</div>
@endif