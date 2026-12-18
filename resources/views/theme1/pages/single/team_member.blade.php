@extends('theme1.app')
@section('content')
    <div id="single-page">
        <div class="jumbo-holder">
            <div class="jumbo">
                <a class="link" href="/">Home</a>
                <a class="link" href="{{ route('team.type') }}">Teams</a>
                @if ($member->type)
                    <a class="link" href="{{ route('team', ['id' => $member->type->id]) }}">{{ $member->type->name }}</a>
                @endif
                <span class="link">{{ $member->name }}</span>
            </div>
        </div>
        <div class="content">
            <div class="container">
                <div class="row">
                    <div class="col-md-3 text-center">
                        <div class="py-3">
                            <div class="shadow" style="border-radius: 10px; overflow: hidden;">
                                <img src="{{ asset($member->image ?: 'admin/img/user.svg') }}" class="w-100" alt="{{ $member->name }}">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-9 py-3">
                        <div class="p-3 bg-grey shadow mb-3">
                            <h3 class="m-0 fw-bolder text-blue">{{ $member->name }}</h3>
                            @if ($member->designation)
                                <div class="text-secondary mt-1">{{ $member->designation }}</div>
                            @endif
                        </div>
                        <div class="p-3">
                            <ul class="list-unstyled mb-3">
                                @if ($member->email)
                                    <li><strong>Email:</strong> <a href="mailto:{{ $member->email }}">{{ $member->email }}</a></li>
                                @endif
                                @if ($member->phone)
                                    <li><strong>Phone:</strong> <a href="tel:{{ $member->phone }}">{{ $member->phone }}</a></li>
                                @endif
                                @if ($member->addr)
                                    <li><strong>Address:</strong> {{ $member->addr }}</li>
                                @endif
                            </ul>
                            <div class="mb-3">
                                @if ($member->fb)
                                    <a href="{{ $member->fb }}" target="_blank" class="me-3"><i class="fab fa-facebook-f"></i> Facebook</a>
                                @endif
                                @if ($member->tw)
                                    <a href="{{ $member->tw }}" target="_blank" class="me-3"><i class="fab fa-twitter"></i> Twitter</a>
                                @endif
                                @if ($member->li)
                                    <a href="{{ $member->li }}" target="_blank"><i class="fab fa-linkedin-in"></i> LinkedIn</a>
                                @endif
                            </div>
                            @if ($member->desc)
                                <div class="desc text-justify">
                                    {!! $member->desc !!}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
@endsection
