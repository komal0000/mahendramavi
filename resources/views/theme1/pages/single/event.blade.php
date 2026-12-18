@extends('theme1.app')
@section('content')
    <div id="single-page">
        <div class="jumbo-holder">
            <div class="jumbo">
                <a class="link" href="/">Home</a>
                <a class="link" href="{{ route('events') }}">Events</a>
                <span class="link">{{ $data->title }}</span>
            </div>
        </div>

        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <div class="content">
                        <div class="title p-0">
                            {{ $data->title }}
                        </div>
                        <div class="feature-image">
                            <img id="feature-image" src="{{asset($data->image)}}" alt="">
                        </div>
                        <div class="d-block d-md-flex justify-content-between py-3">
                            <div class="col-md-4 p-0">
                                <span>
                                    <span class="text-yellow-lite pe-1">
                                        <i class="fas fa-calendar-alt"></i>
                                    </span>
                                    <small>

                                        <span class="">
                                            {{ $data->start->format('jS M, Y') }}
    
                                        </span>
                                        @if ($data->start!=$data->end) 
                                            -
                                            <span class="">
                                                {{ $data->end->format('jS M, Y') }}
    
                                            </span>
                                        @endif
                                    </small>
                                </span>
                            </div>
                            <div class="col-md-4 p-0 text-start text-md-center">
                                <small>
                                    <span class="text-yellow-lite pe-1">
                                        <i class="fas fa-clock"></i>
                                    </span>
                                    <span class="">
                                        {{ $data->start_time }}
                                    </span>
                                    -
                                    <span class="">
                                        {{ $data->end_time }}

                                    </span>
                                </small>
                            </div>
                            <div class="col-md-4 p-0 text-start text-md-end">
                                <small>

                                    <span class="text-yellow-lite pe-1">
                                        <i class="fas fa-map-marker-alt me-1"></i>
                                    </span>
                                    <span class="">
                                        {{ $data->addr }}
                                    </span>

                                </small>
                            </div>
                        </div>
                     
                        <div class="short-desc p-2 mb-3 shadow bg-grey">
                            {{ $data->short_desc }}
                        </div>

                        <div class="desc mb-3">
                            {!! $data->desc !!}
                        </div>
                       
                        

                    </div>
                </div>
                <div class="col-md-4 pt-4">
                    <div class="other">
                        <div class="title">Latest Events</div>
                        <span class="divider"></span>
                        @foreach ($others as $other) 
                          <a href="{{route('event',['id'=>$other->id])}}" class="item noimage shadow mb-3">
                            <img src="{{asset($other->image)}}" alt="">
                            <div class="item-title">{{$other->title}}</div>
                          </a>
                        @endforeach
                       

                    </div>


                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')

    <script>
        function resize(ele) {
            let h = $(ele).height();
            let w = $(ele).width();
            let _h = $(ele).parent().height();
            let _w = $(ele).parent().width();
            if (h > 400) {
                $(ele).parent().height("400px");
                let ratio = 400 / h;
                $(ele).height('400px');
                $(ele).width((ratio * w) + 'px');
            }
        }
        $(document).ready(function() {
            resize(document.getElementById('feature-image'));


        });
    </script>

@endsection