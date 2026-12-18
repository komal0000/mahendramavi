@extends('theme2.app')
@section('content')
    @php $a = json_decode($data->desc ?? ''); @endphp
    <div id="single-page">
        <div class="jumbo-holder">
            <div class="jumbo">
                <a class="link" href="/">Home</a>
                <a class="link" href="{{ route('alumni') }}">Alumni</a>
                <span class="link">{{ $data->title }}</span>
            </div>
        </div>
        <div class="content">
            <div class="container">
                <div class="row">
                    <div class="col-md-8">
                        <div class="t2-profile-card">
                            <div class="row g-4 align-items-center">
                                <div class="col-md-4 text-center">
                                    <img class="t2-profile-img" src="{{ asset($data->image) }}" alt="{{ $data->title }}">
                                </div>
                                <div class="col-md-8">
                                    <h2 class="t2-profile-name">{{ $data->title }}</h2>
                                    @if (!empty($a->alu_1))
                                        <span class="t2-batch-badge t2-batch-badge-inline"><i class="fas fa-graduation-cap"></i> Batch: {{ $a->alu_1 }}</span>
                                    @endif
                                    @if (!empty($a->alu_2) || !empty($a->alu_3))
                                        <p class="t2-alumni-role mt-2">
                                            {{ $a->alu_2 ?? '' }}@if (!empty($a->alu_2) && !empty($a->alu_3)) <span>at</span> @endif{{ $a->alu_3 ?? '' }}
                                        </p>
                                    @endif
                                    @if (!empty($a->alu_4))
                                        <p class="t2-alumni-loc"><i class="fas fa-map-marker-alt"></i> Currently in {{ $a->alu_4 }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        @if (!empty($data->short_desc))
                            <p class="fw-semibold text-blue mt-4">{{ $data->short_desc }}</p>
                        @endif
                        @if (!empty($a->alu_5))
                            <div class="desc text-justify mt-3">
                                {!! $a->alu_5 !!}
                            </div>
                        @endif
                    </div>
                    <div class="col-md-4 pt-4">
                        <div class="other">
                            <div class="title">More Alumni</div>
                            <span class="divider"></span>
                            @foreach ($others as $other)
                                @php $o = json_decode($other->desc ?? ''); @endphp
                                <a href="{{ route('page', ['id' => $other->id]) }}" class="item shadow mb-3">
                                    <div class="d-flex align-items-center gap-3 p-2">
                                        <img src="{{ asset($other->image) }}" alt="" style="width:56px;height:56px;object-fit:cover;border-radius:50%;">
                                        <div>
                                            <div class="fw-bold text-blue">{{ $other->title }}</div>
                                            <small class="text-grey">{{ $o->alu_2 ?? '' }}@if (!empty($o->alu_1)) · {{ $o->alu_1 }}@endif</small>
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
