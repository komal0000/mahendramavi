@extends('theme2.app')
@section('content')
    <div id="single-page">
        <div class="jumbo-holder">
            <div class="jumbo">
                <a class="link" href="/">Home</a>
                <span class="link">Events</span>
            </div>
        </div>
        <div class="content">
            <div class="container">
                <div class="t2-head">
                    <span class="t2-eyebrow"><i class="fas fa-book-open"></i> Events</span>
                    <div class="title">Our Upcoming <span class="t2-acc">Events</span></div>
                    <span class="divider"></span>
                </div>
                <div class="row mt-4 g-4">
                    @forelse ($data as $event)
                        <div class="col-md-4 col-12">
                            <a href="{{ route('event', ['id' => $event->id]) }}" class="block t2-card t2-event-card">
                                <div class="t2-event-loc"><i class="fas fa-map-marker-alt"></i> {{ $event->addr }}</div>
                                <div class="image">
                                    <img class="w-100" src="{{ asset($event->image) }}" alt="">
                                    <span class="t2-event-date">
                                        <strong>{{ $event->start->format('d') }}</strong>
                                        <small>{{ $event->start->format('M') }}</small>
                                    </span>
                                </div>
                                <div class="block-desc px-3 py-3">
                                    <div class="t2-meta">
                                        <span><i class="far fa-calendar-alt"></i> {{ $event->start->format('jS M, Y') }}@if ($event->start != $event->end) – {{ $event->end->format('jS M, Y') }}@endif</span>
                                        <span><i class="far fa-clock"></i> {{ $event->start_time }} – {{ $event->end_time }}</span>
                                    </div>
                                    <h5>{{ $event->title }}</h5>
                                    <p>{{ $event->short_desc }}</p>
                                    <span class="t2-join-btn">Join Event <i class="fas fa-arrow-right"></i></span>
                                </div>
                            </a>
                        </div>
                    @empty
                        <p class="text-center text-grey py-5" style="width:100%">No events scheduled yet — please check back soon.</p>
                    @endforelse
                </div>
                @if (method_exists($data, 'links'))
                    <div class="mt-4 d-flex justify-content-center">{{ $data->links() }}</div>
                @endif
            </div>
        </div>
    </div>
@endsection
