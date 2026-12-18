@extends('theme2.app')
@section('content')
    <div id="single-page">
        <div class="jumbo-holder">
            <div class="jumbo">
                <a class="link" href="/">Home</a>
                <a class="link" href="{{ route('page.type', ['type' => $data->type]) }}">{{ $type[1] }}</a>
                <span class="link">{{ $data->title }}</span>
            </div>
        </div>
        <div class="content">
            <div class="container">
                <div class="row g-4">
                    <div class="col-md-8">
                        <div class="t2-head t2-head-left" style="margin-bottom:14px">
                            <span class="t2-eyebrow"><i class="fas fa-book-open"></i> {{ $type[0] }}</span>
                            <div class="title" style="font-size:36px">{{ $data->title }}</div>
                            <span class="divider"></span>
                        </div>
                        <div class="t2-meta">
                            <span><i class="far fa-calendar-alt"></i> {{ $data->created_at->format('jS M, Y') }}</span>
                            @foreach ($data->files as $file)
                                <a class="t2-join-btn" style="margin-top:0" target="_blank" href="{{ asset($file->file) }}"><i class="fas fa-download"></i> {{ $file->title }}</a>
                            @endforeach
                        </div>
                        @if (!empty($data->short_desc))
                            <div class="t2-callout mt-2">{{ $data->short_desc }}</div>
                        @endif
                        <div class="desc mt-3">
                            {!! $data->desc !!}
                        </div>
                    </div>
                    <div class="col-md-4 pt-4">
                        <div class="other">
                            <div class="title">Latest {{ $type[1] }}</div>
                            <span class="divider"></span>
                            @foreach ($others as $other)
                                <a href="{{ route('page', ['id' => $other->id]) }}" class="item shadow mb-3">
                                    <div class="d-flex align-items-center gap-3 p-2">
                                        <span class="t2-notice-date" style="flex-basis:62px;width:62px">
                                            <strong style="font-size:20px">{{ $other->created_at->format('d') }}</strong>
                                            <small>{{ $other->created_at->format('M Y') }}</small>
                                        </span>
                                        <div class="fw-bold text-blue">{{ $other->title }}</div>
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
