@extends('front.app')
@section('content')
    <div id="single-page">
        <div class="jumbo">
            <a class="link" href="/">Home</a>
            <a class="link" href="{{ route('page.type', ['type' => $data->type]) }}">{{ $type[1] }}</a>
            <span class="link">{{ $data->title }}</span>
        </div>
        <div class="content">
            <div class="container">
                <div class="row">
                    <div class="col-md-8 mb-3">
                        <div class="title">
                            {{ $data->title }}
                        </div>
                        @if (!in_Array($data->type, ['not']))

                            <div class="feature-image">
                                <img id="feature-image" src="{{ asset($data->image) }}" alt="">
                            </div>
                        @endif
                        @if (in_Array($data->type, ['not', 'news']))
                            <div class="d-block d-md-flex justify-content-between py-3">
                                <div class="col-md-4 p-0">
                                    <span>
                                        <span class="text-yellow-lite pe-1">
                                            <i class="fas fa-calendar-alt"></i>
                                        </span>
                                        <span class="">
                                            {{ $data->created_at->format('jS M, Y') }}

                                        </span>
                                    </span>
                                </div>
                            </div>
                        @endif


                        <div class="short-desc">
                            {{ $data->short_desc }}
                        </div>

                        @if (count($type[2]) > 0)
                            @php
                                $i = 0;
                            @endphp
                            <style>
                                .tab-pane{
                                    padding:15px;
                                    overflow-x: auto;
                                }
                                .tab-pane table{
                                    width: 100% !important;
                                }
                                .tab-pane tbody, .tab-pane td, .tab-pane tfoot, .tab-pane th,.tab-pane thead,.tab-pane tr {
                                    border: 1px solid black;
                                }
                                .tab-pane th,.tab-pane td{
                                    padding:5px;
                                }
                            </style>
                            <div class="tabs">
                                <ul class="nav nav-tabs" id="myTab" role="tablist">
                                    @foreach ($type[2] as $key => $descType)
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link {{ $i++ == 0 ? 'active' : '' }}" id="home-tab"
                                                data-bs-toggle="tab" data-bs-target="#{{ $key }}" type="button"
                                                role="tab" aria-controls="home"
                                                aria-selected="true">{{ $descType }}</button>
                                        </li>
                                        @php
                                            $i += 1;
                                        @endphp
                                    @endforeach

                                </ul>
                                @php
                                    $desc = (array) json_decode($data->desc);
                                    $i = 0;
                                @endphp
                                <!-- Tab panes -->
                                <div class="tab-content">
                                    @foreach ($type[2] as $key => $descType)
                                        <div class="tab-pane p-2 {{ $i == 0 ? 'active' : '' }}" id="{{ $key }}"
                                            role="tabpanel" aria-labelledby="{{ $key }}-tab">
                                            {!! $desc[$key] !!}
                                        </div>
                                        @php
                                            $i += 1;
                                        @endphp
                                    @endforeach

                                </div>

                            </div>
                        @else
                            <div class="desc">
                                {!! $data->desc !!}
                            </div>
                        @endif
                        @php
                            $i = 0;
                        @endphp
                        @if ($data->files->count() > 0)
                            @if (in_Array($data->type, ['not']))
                                <div class="py-2">
                                    @foreach ($data->files as $file)
                                        <a target="_blank" class="text-yellow-lite fw-bolder"
                                            href="{{ asset($file->file) }}" class="d-inline-block"> {{ $file->title }} <i
                                                class=" ms-1 fas fa-download"></i></a>
                                    @endforeach
                                </div>
                            @else
                                <div class="py-3">
                                    <div class="gallery">
                                        @foreach ($data->files as $file)

                                        @endforeach
                                        <div class="item" data-index="{{ $i++ }}">
                                            <img src="{{ asset('uploads/setting/logo.jpg') }}"
                                                data-src="{{ asset($file->file) }}" alt="">
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endif
                    </div>
                    <div class="col-md-4">
                        <div class="title after">
                            @if ($data->type!='about')
                            Other {{ $type[1] }}
                            @else
                            More {{ $type[1] }}
                            @endif
                        </div>
                        @includeIf('front.pages.single.page_min')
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
