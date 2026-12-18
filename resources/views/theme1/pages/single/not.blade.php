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
                        <div class="title p-0">
                            {{ $data->title }}
                        </div>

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
                        <div class="py-2">
                            @foreach ($data->files as $file)
                                <a target="_blank" class="text-red fw-bolder" href="{{ asset($file->file) }}"
                                    class="d-inline-block"> {{ $file->title }} <i class=" ms-1 fas fa-download"></i></a>
                            @endforeach
                        </div>
                        <div class="short-desc p-2 mb-3 shadow bg-grey">
                            {{ $data->short_desc }}
                        </div>

                        <div class="desc">
                            {!! $data->desc !!}
                        </div>
                    </div>
                </div>
                <div class="col-md-4 pt-4">
                    <div class="other">
                        <div class="title">Latest {{$type[1]}}</div>
                        <span class="divider"></span>
                        @foreach ($others as $other) 
                          <a href="{{route('page',['id'=>$other->id])}}" class="item noimage shadow mb-3">
                              <div class="item-title">{{$other->title}}</div>
                          </a>
                        @endforeach
                       

                    </div>


                </div>
            </div>
        </div>
    </div>
@endsection
