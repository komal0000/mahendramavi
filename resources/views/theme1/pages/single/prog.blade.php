@extends('theme1.app')
@section('style')
<link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@4.0/dist/fancybox.css"
    />
@endsection
@section('content')
    @php
    $desc = (array) json_decode($data->desc);
    $i = 0;
    // dd($data);
    @endphp
    <div id="course-page">
        <div class="jumbo">
            <div class="container">
                <div class="links">
                    <a class="link" href="/">Home</a>
                    <a class="link"
                        href="{{ route('page.type', ['type' => $data->type]) }}">{{ $type[1] }}</a>
                    <span class="link">{{ $desc['prog_06'] ?? '' }}</span>
                </div>
                <div class="title">
                    {{ $data->title }}
                </div>
                <div class="short-desc">
                    {{ $data->short_desc }}
                </div>
            </div>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    @if (($desc['prog_05'] ?? '')!='')

                    <div class="section bg-grey ">

                        <div class="section-desc">
                            {!! $desc['prog_05'] ?? '' !!}
                        </div>
                    </div>
                    @endif
                    @if (($desc['prog_01'] ?? '')!='')

                    <div class="section ">
                        <div class="section-title">
                            Fee Structure
                        </div>
                        <span class="section-divider"></span>
                        <div class="section-desc">
                            {!! $desc['prog_01'] ?? '' !!}
                        </div>
                    </div>
                    @endif
                    @if (($desc['prog_02'] ?? '')!='')

                    <div class="section ">
                        <div class="section-title">
                            Lab
                        </div>
                        <span class="section-divider"></span>
                        <div class="section-desc">
                            {!! $desc['prog_02'] ?? '' !!}
                        </div>
                    </div>
                    @endif
                    @if (($desc['prog_04'] ?? '')!='')

                    <div class="section ">
                        <div class="section-title">
                            Achivements
                        </div>
                        <span class="section-divider"></span>
                        <div class="section-desc">
                            {!! $desc['prog_04'] ?? '' !!}
                        </div>
                    </div>
                    @endif
                    @php
                        $i = 0;
                    @endphp
                    @if ($data->files->count() > 0)
                        <div class="py-3">
                            <div id="gallery" class="gallery ">
                                @foreach ($data->files as $file)
                                <div class="item col-md-4 col-6 p-0 " data-index="{{ $i++ }}">
                                    <img data-fancybox="gallery" class="w-100" src="{{ asset($file->file) }}"
                                        data-src="{{ asset($file->file) }}" alt="">
                                </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
                <div class="col-md-4 pt-4">
                    <div class="other">
                        <div class="title">Other {{ $type[1] }}</div>
                        <span class="divider"></span>
                        @foreach ($others as $other)
                            <a href="{{ route('page', ['id' => $other->id]) }}" class="item noimage shadow mb-3">
                                <img  src="{{ asset($other->image) }}" alt="">
                                <div class="item-title">{{ $other->title }}</div>
                            </a>
                        @endforeach


                    </div>


                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
@if ($data->files->count() > 0)
    @includeIf('front.pages.single.gallery_full')
@endif
@endsection
