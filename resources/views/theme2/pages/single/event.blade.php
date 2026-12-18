@extends('theme2.app')
@section('content')
    <div id="single-page">
        <div class="jumbo-holder">
            <div class="jumbo">
                <a class="link" href="/">Home</a>
                <a class="link" href="{{ route('events') }}">Events</a>
                <span class="link">{{ $data->title }}</span>
            </div>
        </div>
        <div class="content">
            <div class="container">
                <div class="row g-4">
                    <div class="col-md-8">
                        <div class="t2-head t2-head-left" style="margin-bottom:14px">
                            <span class="t2-eyebrow"><i class="fas fa-book-open"></i> Event</span>
                            <div class="title" style="font-size:36px">{{ $data->title }}</div>
                            <span class="divider"></span>
                        </div>
                        @if (!empty($data->image))
                            <img class="t2-detail-img" id="feature-image" src="{{ asset($data->image) }}" alt="">
                        @endif
                        <div class="row g-3 mt-3">
                            <div class="col-md-4">
                                <div class="t2-meta-box">
                                    <i class="far fa-calendar-alt"></i>
                                    <strong>{{ $data->start->format('jS M, Y') }}</strong>
                                    @if ($data->start != $data->end)
                                        <small>to {{ $data->end->format('jS M, Y') }}</small>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="t2-meta-box">
                                    <i class="far fa-clock"></i>
                                    <strong>{{ $data->start_time }} – {{ $data->end_time }}</strong>
                                    <small>Event Time</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="t2-meta-box">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <strong>{{ $data->addr }}</strong>
                                    <small>Venue</small>
                                </div>
                            </div>
                        </div>
                        @if (!empty($data->short_desc))
                            <div class="t2-callout mt-4">{{ $data->short_desc }}</div>
                        @endif
                        <div class="desc mb-3 mt-3">
                            {!! $data->desc !!}
                        </div>
                    </div>
                    <div class="col-md-4 pt-4">
                        <div class="other">
                            <div class="title">Latest Events</div>
                            <span class="divider"></span>
                            @foreach ($others as $other)
                                <a href="{{ route('event', ['id' => $other->id]) }}" class="item shadow mb-3">
                                    <div class="d-flex align-items-center gap-3 p-2">
                                        <img src="{{ asset($other->image) }}" alt="" style="width:64px;height:64px;object-fit:cover;border-radius:14px;">
                                        <div>
                                            <div class="fw-bold text-blue">{{ $other->title }}</div>
                                            <small class="text-grey">{{ $other->start->format('jS M, Y') }}</small>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        function resize(ele) {
            if (!ele) return;
            let h = $(ele).height();
            let w = $(ele).width();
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
