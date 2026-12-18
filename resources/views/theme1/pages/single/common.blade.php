@extends('theme1.app')
@section('content')
    <div id="single-page">
        <div class="jumbo-holder">
            <div class="jumbo">
                <a class="link" href="/">Home</a>
                <a class="link" href="{{ route('page.type', ['type' => $data->type]) }}">{{ $type[1] }}</a>
                <span class="link">{{ $data->title }}</span>
            </div>
        </div>

        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <div class="content">
                        <div class="title p-0 text-blue mb-1">
                            {{ $data->title }}
                        </div>
                        <div class="feature-image">
                            <img id="feature-image" src="{{asset($data->image)}}" alt="">
                        </div>
                        @if ($data->type=='news')
                        <div class="d-block d-md-flex justify-content-between py-1">
                            <div class="col-md-4 p-0">
                                <span>
                                    <span class="text-blue pe-1">
                                        <i class="fas fa-calendar-alt"></i>
                                    </span>
                                    <span class="">
                                        {{ $data->created_at->format('jS M, Y') }}
                                    </span>
                                </span>
                            </div>
                        </div>
                        @endif

                        <div class="short-desc p-2 mb-3 mt-3 shadow bg-grey">
                            {{ $data->short_desc }}
                        </div>

                        <div class="desc mb-3">
                            {!! $data->desc !!}
                        </div>
                        @php
                            $i = 0;
                        @endphp
                        @if ($data->files->count() > 0)

                        <div class="py-3">
                            <div class="gallery">
                                @foreach ($data->files as $file)


                                <div class="item w-25" data-index="{{ $i++ }}">
                                    <img src="{{ asset($file->file) }}"
                                        data-src="{{ asset($file->file) }}" alt="">
                                </div>
                                @endforeach
                            </div>
                        </div>

                        @endif

                    </div>
                </div>
                <div class="col-md-4 pt-4">
                    <div class="other">
                        @if ($data->type!='about')
                            <div class="title">Other {{$type[1]}}</div>
                            <span class="divider"></span>
                        @endif
                        @foreach ($others as $other)
                          <a href="{{route('page',['id'=>$other->id])}}" class="item noimage shadow mb-3">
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

    @if ($data->files->count() > 0)
        @includeIf('front.pages.single.gallery_module')
    @endif
@endsection
