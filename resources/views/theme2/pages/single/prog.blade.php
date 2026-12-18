@extends('theme2.app')
@section('style')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@4.0/dist/fancybox.css" />
@endsection
@section('content')
    @php $desc = (array) json_decode($data->desc); @endphp
    <div id="course-page">
        <div class="jumbo">
            <div class="container">
                <div class="links">
                    <a class="link" href="/">Home</a>
                    <a class="link" href="{{ route('page.type', ['type' => $data->type]) }}">{{ $type[1] }}</a>
                    <span class="link">{{ $desc['prog_06'] ?? '' }}</span>
                </div>
                <div class="title">{{ $data->title }}</div>
                <div class="short-desc">{{ $data->short_desc }}</div>
                @if (!empty($desc['prog_06']))
                    <span class="t2-course-cat t2-course-cat-inline"><i class="far fa-bookmark"></i> {{ $desc['prog_06'] }}</span>
                @endif
            </div>
        </div>
        <div class="container">
            <div class="row g-4">
                <div class="col-md-8">
                    @if (!empty($data->image))
                        <img class="t2-detail-img mt-4" src="{{ asset($data->image) }}" alt="">
                    @endif
                    @if (($desc['prog_05'] ?? '') != '')
                        <div class="t2-course-sec mt-4">
                            <div class="t2-course-sec-title">About This Course</div>
                            <div class="section-desc">{!! $desc['prog_05'] ?? '' !!}</div>
                        </div>
                    @endif
                    @if (($desc['prog_01'] ?? '') != '')
                        <div class="t2-course-sec">
                            <div class="t2-course-sec-title">Fee Structure</div>
                            <div class="section-desc">{!! $desc['prog_01'] ?? '' !!}</div>
                        </div>
                    @endif
                    @if (($desc['prog_02'] ?? '') != '')
                        <div class="t2-course-sec">
                            <div class="t2-course-sec-title">Lab Facilities</div>
                            <div class="section-desc">{!! $desc['prog_02'] ?? '' !!}</div>
                        </div>
                    @endif
                    @if (($desc['prog_04'] ?? '') != '')
                        <div class="t2-course-sec">
                            <div class="t2-course-sec-title">Achievements</div>
                            <div class="section-desc">{!! $desc['prog_04'] ?? '' !!}</div>
                        </div>
                    @endif
                    @if ($data->files->count() > 0)
                        <div class="row g-3 mt-2" id="gallery">
                            @foreach ($data->files as $file)
                                <div class="col-md-4 col-6">
                                    <img class="t2-gallery-img" style="height:180px" data-fancybox="gallery" src="{{ asset($file->file) }}" data-src="{{ asset($file->file) }}" alt="">
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
                <div class="col-md-4 pt-4">
                    <div class="other">
                        <div class="title">Other {{ $type[1] }}</div>
                        <span class="divider"></span>
                        @foreach ($others as $other)
                            <a href="{{ route('page', ['id' => $other->id]) }}" class="item shadow mb-3">
                                <div class="d-flex align-items-center gap-3 p-2">
                                    <img src="{{ asset($other->image) }}" alt="" style="width:64px;height:64px;object-fit:cover;border-radius:14px;">
                                    <div class="fw-bold text-blue">{{ $other->title }}</div>
                                </div>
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
