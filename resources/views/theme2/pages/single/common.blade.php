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
                        <div class="pb-3">
                            <div class="t2-head t2-head-left" style="margin-bottom:14px">
                                <span class="t2-eyebrow"><i class="fas fa-book-open"></i> {{ $type[0] }}</span>
                                <div class="title" style="font-size:36px">{{ $data->title }}</div>
                                <span class="divider"></span>
                            </div>
                            @if (!empty($data->image))
                                <img class="t2-detail-img" id="feature-image" src="{{ asset($data->image) }}" alt="">
                            @endif
                            @if ($data->type == 'news')
                                <div class="t2-meta mt-3">
                                    <span><i class="far fa-calendar-alt"></i> {{ $data->created_at->format('jS M, Y') }}</span>
                                </div>
                            @endif
                            @if (!empty($data->short_desc))
                                <div class="t2-callout mt-3">{{ $data->short_desc }}</div>
                            @endif
                            <div class="desc mb-3 mt-3">
                                {!! $data->desc !!}
                            </div>
                            @if ($data->files->count() > 0)
                                <div class="row g-3 mt-2">
                                    @foreach ($data->files as $file)
                                        <div class="col-md-4 col-6">
                                            <img class="t2-gallery-img" style="height:180px" src="{{ asset($file->file) }}" alt="">
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-4 pt-4">
                        <div class="other">
                            @if ($data->type != 'about')
                                <div class="title">Other {{ $type[1] }}</div>
                                <span class="divider"></span>
                            @endif
                            @foreach ($others as $other)
                                <a href="{{ route('page', ['id' => $other->id]) }}" class="item shadow mb-3">
                                    <div class="d-flex align-items-center gap-3 p-2">
                                        <img src="{{ asset($other->image) }}" alt="" style="width:64px;height:64px;object-fit:cover;border-radius:14px;">
                                        <div>
                                            <div class="fw-bold text-blue">{{ $other->title }}</div>
                                            <small class="text-grey">{{ \Illuminate\Support\Str::limit($other->short_desc, 50) }}</small>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>

                @if ($data->type == 'about')
                    @include('theme2.pages.teachers_preview')
                @endif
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
