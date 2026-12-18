@extends('theme2.app')
@section('content')
    @php $desc = json_decode($data->desc ?? ''); @endphp
    <div id="single-page">
        <div class="jumbo-holder">
            <div class="jumbo">
                <a class="link" href="/">Home</a>
                <span class="link">{{ $data->title }}</span>
            </div>
        </div>
        <div class="content">
            <div class="container">
                <div class="row g-4">
                    <div class="col-md-8">
                        <div class="t2-profile-card">
                            <div class="row g-4 align-items-center">
                                <div class="col-md-4 text-center">
                                    <img class="t2-profile-img t2-member-img" src="{{ asset($data->image) }}" alt="">
                                </div>
                                <div class="col-md-8">
                                    <span class="t2-eyebrow"><i class="fas fa-book-open"></i> Message From</span>
                                    <h2 class="t2-profile-name mt-2">{{ $desc->msg_1 ?? $data->title }}</h2>
                                    @if (!empty($desc->msg_2))
                                        <p class="t2-alumni-role">{{ $desc->msg_2 }}</p>
                                    @endif
                                    @if (!empty($desc->msg_3))
                                        <p class="t2-member-contact"><i class="fas fa-phone-alt"></i> {{ $desc->msg_3 }}</p>
                                    @endif
                                    @if (!empty($desc->msg_5))
                                        <div class="text-grey mt-2">{!! $desc->msg_5 !!}</div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @if (!empty($data->short_desc))
                            <p class="fw-semibold text-blue mt-4">{{ $data->short_desc }}</p>
                        @endif
                        @if (!empty($desc->msg_4))
                            <div class="desc text-justify">{!! $desc->msg_4 !!}</div>
                        @endif
                    </div>
                    <div class="col-md-4 pt-4">
                        <div class="other">
                            <div class="title">Other Messages</div>
                            <span class="divider"></span>
                            @foreach ($others as $other)
                                @php $o = json_decode($other->desc ?? ''); @endphp
                                <a href="{{ route('page', ['id' => $other->id]) }}" class="item shadow mb-3">
                                    <div class="d-flex align-items-center gap-3 p-2">
                                        <img src="{{ asset($other->image) }}" alt="" style="width:56px;height:56px;object-fit:cover;border-radius:50%;">
                                        <div>
                                            <div class="fw-bold text-blue">{{ $o->msg_1 ?? $other->title }}</div>
                                            <small class="text-grey">{{ $o->msg_2 ?? '' }}</small>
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
