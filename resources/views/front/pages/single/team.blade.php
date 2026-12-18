@extends('front.app')
@section('style')
    <style>
        /* //TODO add to style */
        .member {
            display: block;
            color: inherit;
            text-decoration: none;
            position: relative;
            overflow: hidden;
            height: 100%;

        }

        .member>img {
            transition: 1s all;
        }

        .member:hover>img {
            transform: scale(1.1);
        }

        .member-desc {
            transition: 1s all;

            /* position: absolute;
            bottom: 0px;
            left:0px;
            right: 0px;
            top:0px; */
            padding: 10px 15px;
            font-weight: 500;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            text-align: center
                /* color:white; */

                /* display: flex;
            align-items: flex-end; */
                /* background: rgba(0, 0, 0, 0.2) */
        }

        .noshow {
            display: none;
            transition: 1s all;
            color: white;

        }

        .btn-yellow,
        .btn-yellow:hover {
            background-color: var(--color-yellow-lite);
            color: white;
            font-weight: 500;
            min-width: 150px;
        }

    </style>
@endsection
@section('content')
    <div id="single-page">
        <div class="jumbo">
            <a class="link" href="/">Home</a>
            <a class="link" href="{{ route('team.type') }}">Teams</a>
            <span class="link">{{ $type->name }}</span>
        </div>
        <div class="content">
            <div class="container">
                <div>
                    <div class="row">

                            @foreach ($members as $member)
                                <div class="col-md-3 mb-4">
                                    <a class="shadow member" href="{{ route('team.single', ['id' => $member->id]) }}">
                                        <img src="{{ asset($member->image) }}" class="w-100" alt="">
                                        <div class="member-desc">
                                            <strong>
                                                {{ $member->name }}
                                            </strong>
                                            <br>
                                            <div>

                                                {{ $member->designation }}
                                            </div>
                                            
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                      
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')


@endsection
