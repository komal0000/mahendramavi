@extends('theme2.app')
@section('content')
    <div id="single-page">
        <div class="jumbo-holder">
            <div class="jumbo">
                <a class="link" href="/">Home</a>
                <a class="link" href="{{ route('team.type') }}">Teachers</a>
                @if ($member->type)
                    <a class="link" href="{{ route('team', ['id' => $member->type->id]) }}">{{ $member->type->name }}</a>
                @endif
                <span class="link">{{ $member->name }}</span>
            </div>
        </div>
        <div class="content">
            <div class="container">
                <div class="t2-profile-card">
                    <div class="row g-4 align-items-center">
                        <div class="col-md-4 text-center">
                            <img class="t2-profile-img t2-member-img" src="{{ asset($member->image ?: 'admin/img/user.svg') }}" alt="{{ $member->name }}">
                        </div>
                        <div class="col-md-8">
                            <h2 class="t2-profile-name">{{ $member->name }}</h2>
                            @if ($member->designation)
                                <p class="t2-alumni-role">{{ $member->designation }}</p>
                            @endif
                            <ul class="list-unstyled t2-member-contact">
                                @if ($member->email)
                                    <li><i class="fas fa-envelope"></i><a href="mailto:{{ $member->email }}">{{ $member->email }}</a></li>
                                @endif
                                @if ($member->phone)
                                    <li><i class="fas fa-phone-alt"></i><a href="tel:{{ $member->phone }}">{{ $member->phone }}</a></li>
                                @endif
                                @if ($member->addr)
                                    <li><i class="fas fa-map-marker-alt"></i>{{ $member->addr }}</li>
                                @endif
                            </ul>
                            <div class="t2-member-social">
                                @if ($member->fb)
                                    <a href="{{ $member->fb }}" target="_blank"><i class="fab fa-facebook-f"></i></a>
                                @endif
                                @if ($member->tw)
                                    <a href="{{ $member->tw }}" target="_blank"><i class="fab fa-twitter"></i></a>
                                @endif
                                @if ($member->li)
                                    <a href="{{ $member->li }}" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @if ($member->desc)
                    <div class="desc text-justify mt-4 t2-member-desc">
                        {!! $member->desc !!}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
