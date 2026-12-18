@if ($events->isNotEmpty())
<div class="section bg-grey">
    <div class="t2-head">
        <span class="t2-eyebrow"><i class="fas fa-book-open"></i> Calendar</span>
        <div class="title">Upcoming <span class="t2-acc">Events</span></div>
        <span class="divider"></span>
        @if (!empty($setting->event))<div class="desc">{{ $setting->event }}</div>@endif
    </div>
    <div class="row mt-4 g-4">
        @foreach ($events as $event)
            <div class="col-md-4 col-12">
                <a href="{{route('event',['id'=>$event->id])}}" class="block t2-card t2-event-card">
                    <div class="image">
                        <img class="w-100" src="{{asset($event->image)}}" alt="">
                        <span class="t2-event-date">
                            <strong>{{ $event->start->format('d') }}</strong>
                            <small>{{ $event->start->format('M') }}</small>
                        </span>
                    </div>
                    <div class="block-desc px-3 py-3">
                        <h5>{{$event->title}}</h5>
                        <p>{{$event->short_desc}}</p>
                        <div class="t2-meta">
                            <span><i class="fas fa-map-marker-alt"></i> {{$event->addr}}</span>
                            <span><i class="fas fa-clock"></i> {{ $event->start_time }} - {{ $event->end_time }}</span>
                        </div>
                        <span class="t2-join-btn">Join Event <i class="fas fa-arrow-right"></i></span>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
    <div class="text-center mt-4">
        <a class="t2-btn-outline" href="{{ route('events') }}">View All Events <i class="fas fa-arrow-right"></i></a>
    </div>
</div>
@endif
