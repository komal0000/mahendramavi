@extends('front.app')
@section('style')
    <style>
        /* //TODO ass to style */
        #home-page .owl-home .item{
            min-height: auto;
        }
        #home-page .page-inner .home-notices .notice:hover{
            background: rgba(12, 49, 78,0.2);
            cursor: pointer;
        }
    </style>
@endsection
@section('content')
    <div id="home-page">
        <div>
            @includeIf('front.pages.home.slider')
        </div>
        <div class="page-inner">
            <marquee behavior="" direction="" class="mb-3">
                @foreach ($notices as $notice)
                    <div class="d-inline-block me-3" >{{$notice->title}}</div>
                @endforeach
            </marquee>
            <div class="row shadow m-0">
                <div class="col-md-6 p-0" data-aos="fade-right">
                    <div class="home-notices">
                        <div class="title">
                            Latest Notices
                        </div>
                        @foreach ($notices as $notice)
                        <div class="notice">
                            <span class="date">
                                <span class="day">{{$notice->updated_at->format('jS')}}</span>
                                <span class="month">{{$notice->updated_at->format('M')}}</span>
                            </span>
                            <a href="{{route('page',['id'=>$notice->id])}}" >
                                {{$notice->title}}
                                {{-- <span class="more">View More</span> --}}
                            </a>
                        </div>
                        @endforeach

                    </div>
                </div>
                <div class="col-md-6" data-aos="fade-left">
                    <div class="about-tabs">
                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                            @php  $i=0; @endphp
                            @foreach ($setting->about_title as $title)
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link {{$i++==0?'active':''}}" id="about-tab" data-bs-toggle="tab"
                                        data-bs-target="#about-{{ $title->id }}" type="button" role="tab"
                                        aria-controls="about" aria-selected="true">{{ $title->title }}</button>
                                </li>
                            @php  $i+=1; @endphp

                            @endforeach
                        </ul>
                        <!-- <hr class="mt-1"> -->
                        <div class="tab-content" id="myTabContent">
                            @foreach ($abouts as $key => $about)
                                <div class="tab-pane fade show {{ $key == 0 ? 'active' : '' }}" id="about-{{ $about->id }}"
                                    role="tabpanel" aria-labelledby="about-{{ $about->id }}-tab">
                                    <p class="content">
                                        {{ $about->short_desc }}
                                    </p>
                                    <div class="view-detail">
                                        <a href="{{ route('page', ['id' => $about->id]) }}">Read More</a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="programs">
            <div class="title">Our Programs</div>
            <div class="desc">{{ $setting->program }}</div>
            <div class="row mt-5">
                @foreach ($programs as $program)

                    <div class="col-md-4 col-12 mb-4"  data-aos="zoom-in">
                        <div class="program  h-100">
                            <div class="image">
                                <img class="w-100" src="{{ asset($program->image) }}" alt="">
                            </div>
                            <div class="program-desc px-3 py-3">
                                <h5>{{ $program->title }}</h5>
                                <p>
                                    {{ $program->short_desc }}
                                </p>
                                <a href="{{ route('page', ['id' => $program->id]) }}">View More</a>
                            </div>
                        </div>
                    </div>

                @endforeach
            </div>
        </div>
        <div class="why">
            <div class="row m-0">
                <div class="col-md-12">
                    <div class="facilities">
                        <div class="title">Why Choose Us</div>
                        <div class="desc">{{ $setting->why }}</div>
                        <div class="contents">
                            <div class="row">
                                @foreach ($facilities as $facility)
                                    <div class="col-md-3">
                                        <a href="{{route('page.type',['type'=>'fac'])}}" class="facility" >
                                            <img src="{{asset($facility->image)}}" alt="">
                                            <h5>{{$facility->title}}</h5>
                                            <p>{{$facility->short_desc}}</p>
                                        </a>
                                    </div>
                                @endforeach

                            </div>
                        </div>
                    </div>
                </div>
                <!-- <div class="col-md-5 facilities-image p-0">
                    <img src="https://template.hasthemes.com/shiksha/shiksha/assets/img/bg/1.jpg" alt="">
                </div> -->
            </div>
        </div>
        <div class="events" id="home-events">
            <div class="title">Upcomming Events</div>
            <div class="desc">{{ $setting->event }}</div>
            <div class="row">
                @foreach ($events as $event)

                    <div class="col-md-4">
                        <a class="event " href="{{route('event',['id'=>$event->id])}}">
                            <div class="image">
                                <img src="{{asset($event->image)}}"
                                    alt="">
                            </div>
                            <div class="event-desc">
                                <div class="date">

                                    <strong>{{$event->start->format('jS')}} </strong>
                                    <span class="text-grey">{{$event->start->format('M, Y')}}</span>

                                    @if ($event->start!=$event->end)
                                    -
                                    <strong>{{$event->end->format('jS')}} </strong>
                                    <span class="text-grey">{{$event->end->format('M, Y')}}</span>
                                    @endif
                                </div>
                                <h5>{{$event->title}}</h5>
                                <p>
                                    {{$event->short_desc}}
                                </p>
                                <div class="d-flex justify-content-between">
                                    <small>
                                        <i class="fas fa-clock text-yellow-lite"></i>
                                        <span class="text-grey pl-1">
                                            {{$event->start_time}} - {{$event->end_time}}
                                        </span>
                                    </small>
                                    <small>
                                        <i class="fas fa-map-marker-alt text-yellow-lite"></i>
                                        <span class="text-grey pl-1">

                                            {{$event->addr}}
                                        </span>
                                    </small>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="events" id="home-news">
            <div class="title">Latest News</div>
            <div class="desc">{{ $setting->news }}</div>
            <div class="row">
                @foreach ($news as $singleNews)

                <div class="col-md-4">
                    <a class="event " href="{{route('page',['id'=>$singleNews->id])}}">
                        <div class="image">

                            <img src="{{asset($singleNews->image)}}"
                            alt="">
                        </div>
                        <div class="event-desc">
                            <div class="d-flex justify-content-between mb-2 text-grey">
                                <small>{{$singleNews->created_at->format('jS M, y')}}</small>
                                <small>By: Admin</small>
                            </div>
                            <h5>{{$singleNews->title}}</h5>
                            <p>
                               {{$singleNews->short_desc}}
                            </p>
                            <span class="span">
                                View More
                            </span>

                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    @if ($popup!=null)
    <div class="modal fade" id="popupModal" tabindex="-1" aria-labelledby="popupModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            {{-- <div class="modal-header">
            </div> --}}
            <button style="position: absolute;top:-5px;right:-5px;height:30px;width:30px;padding:8px;background:white !important;z-index: 1;border:none;display:flex;align-items: center;justify-content: center;border-radius: 50%;" type="button" class="" data-bs-dismiss="modal" aria-label="Close">
                <img class="w-100" src="data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23000'%3e%3cpath d='M.293.293a1 1 0 011.414 0L8 6.586 14.293.293a1 1 0 111.414 1.414L9.414 8l6.293 6.293a1 1 0 01-1.414 1.414L8 9.414l-6.293 6.293a1 1 0 01-1.414-1.414L6.586 8 .293 1.707a1 1 0 010-1.414z'/%3e%3c/svg%3e" alt="">
                </button>
            <div class="modal-body p-1">
                <img src="{{asset($popup->image)}}" class="w-100 d-none d-md-block" alt="">
                <img src="{{asset($popup->mobile_image)}}" class="w-100 d-block d-md-none" alt="">
            </div>

          </div>
        </div>
      </div>
    @endif
@endsection
@section('script')
    <script src="{{ vasset('front/vendor/owl/owl.carousel.min.js') }}"></script>

    <script>
        const is_mobile=true;
        // const is_mobile=$(window).innerWidth()<426;
        $(document).ready(function() {

            $('.owl-carousel').owlCarousel({
                loop: true,
                margin: 0,
                nav: true,
                items: 1 ,
                autoHeight:true

            });

            @if ($popup!=null)
            $('#popupModal').modal('show');
            @endif

        });
    </script>
@endsection
