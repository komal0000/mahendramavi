@if ($events->isNotEmpty())
<div class="section text-center">
    <div class="title">Upcoming Events</div>
    <span class="divider"></span>
    <br>
    <div class="desc">{{ $setting->event }}</div>
    <div class="row mt-5">
        @foreach ($events as $event)
        <div class="col-md-4 col-12 mb-5">
            <a href="{{route('event',['id'=>$event->id])}}" class="block ">
                <div class="image">
                    <img class="w-100"
                        src="{{asset($event->image)}}"
                        alt="">
                </div>
                <div class="block-desc px-3 py-3">
                    <div class="date">
                        <strong>{{ $event->start->format('jS') }} </strong>
                        <span class="text-grey">{{ $event->start->format('M, Y') }}</span>

                        @if ($event->start != $event->end)
                            -
                            <strong>{{ $event->end->format('jS') }} </strong>
                            <span class="text-grey">{{ $event->end->format('M, Y') }}</span>
                        @endif
                     
                    </div>
                    <h5>{{$event->title}}</h5>
                    <p>
                        {{$event->short_desc}}
                    </p>
                    <div class="d-flex mb-3 justify-content-between">
                        <div class="event-info">
                            <span class="icon">
                                <i class="fas fa-clock "></i>
                            </span>
                            <span class="text">
                                {{ $event->start_time }} - {{ $event->end_time }}
                            </span>
                        </div>
                        <div class="event-info">
                            <span class="icon">
                                <i class="fas fa-map-marker-alt "></i>
                            </span>
                            <span class="text">
                                {{ $event->addr }}
                            </span>
                        </div>
                    </div>
                    <span class="span">View More <i class="fas fa-arrow-circle-right"></i></span>

                </div>
            </a>
        </div>
        @endforeach
        

    </div>
</div>
@endif
