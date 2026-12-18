<div class="page-inner bg-grey">
    <div class="home-notices">
        <div class="title">
            Latest Notices
        </div>
        <span class="divider"></span>
        @foreach ($notices as $notice)
        <div class="notice">
            <span class="date">
                {{$notice->updated_at->format('jS, M, Y')}}
           
            </span>
            <a href="{{route('page',['id'=>$notice->id])}}" >
                {{$notice->title}}
                {{-- <span class="more">View More</span> --}}
            </a>
        </div>
        @endforeach
       
    </div>

</div>