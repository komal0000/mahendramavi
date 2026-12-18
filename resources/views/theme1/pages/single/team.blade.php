@extends('theme1.app')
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
            border-radius: 10px;
            overflow: hidden;
        }

        .member>img {
            transition: 1s all;
        }

        .member:hover>img {
            transform: scale(1.1);
        }

        .member-desc {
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

        .btn-yellow,
        .btn-yellow:hover {
            background-color: var(--color-yellow-lite);
            color: white;
            font-weight: 500;
            min-width: 150px;
        }

        .btn-red,
        .btn-red:hover {
            background-color: var(--color-red);
            color: white;
            font-weight: 400;
            min-width: 150px;
        }

        .divider {
            display: inline-block;
            // position: relative;
            height: 5px;
            border-radius: 30px;
            background-color: #ec5252;
            width: 90px;
            margin-bottom: 10px;
            overflow: hidden;
        }

    </style>
@endsection
@section('content')
    <div id="single-page">
        <div class="jumbo-holder">

            <div class="jumbo">
              <a class="link" href="/">Home</a>
              <a class="link" href="{{ route('team.type') }}">Teams</a>
              <span class="link">{{ $type->name }}</span>
            </div>
        </div>
        <div class="content">
          <div class="container">
            <div>
                <div class="row">

                        @foreach ($members as $member)
                            <div class="col-md-3 mb-4">
                                <a class="shadow member" href="{{ route('team.single', ['id' => $member->id]) }}">
                                    <img src="{{ asset($member->image ?: 'admin/img/user.svg') }}" class="w-100" alt="">
                                    <div class="member-desc text-blue">
                                        <strong>
                                            {{ $member->name }}
                                        </strong>
                                        <br>
                                        <div class="text-grey">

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
