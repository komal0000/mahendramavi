@extends('theme2.app')
@section('content')
    <div id="single-page">
        <div class="jumbo-holder">
            <div class="jumbo">
                <a class="link" href="/">Home</a>
                <span class="link">Teachers</span>
            </div>
        </div>
        <div class="content">
            <div class="container">
                @foreach ($types as $type)
                    <div class="t2-head {{ $loop->first ? '' : 'mt-5' }}">
                        <span class="t2-eyebrow"><i class="fas fa-book-open"></i> Our Teachers</span>
                        <div class="title">Meet With Our <span class="t2-acc">{{ $type->name }}</span></div>
                        <span class="divider"></span>
                    </div>
                    <div class="row mt-4 g-4">
                        @foreach ($type->minPeople() as $member)
                            <div class="col-md-3 col-6 col-12">
                                <a href="{{ route('team.single', ['id' => $member->id]) }}" class="t2-teacher-card">
                                    <div class="t2-teacher-photo">
                                        <img src="{{ asset($member->image ?: 'admin/img/user.svg') }}" alt="">
                                        <span class="t2-teacher-share" aria-hidden="true"><i class="fas fa-share-alt"></i></span>
                                    </div>
                                    <h5>{{ $member->name }}</h5>
                                    <p>{{ $member->designation }}</p>
                                </a>
                            </div>
                        @endforeach
                    </div>
                    <div class="text-center mt-3">
                        <a class="t2-btn-outline" href="{{ route('team', ['id' => $type->id]) }}">View All {{ $type->name }} <i class="fas fa-arrow-right"></i></a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
