@extends('front.app')
@section('style')
    <style>
        /* //TODO add to style */
        .type {
            min-height: 100vh;
        }

        .type-selector {
            padding: 10px 20px;
            cursor: pointer;
            font-weight: 600;
            font-size: 0.9rem;
            display: flex;
            justify-content: space-between;
        }

        .type-selector:hover,
        .type-selector.active {
            background: var(--color-yellow-lite);
            color: white;
            border-top: 1px solid white;
        }

        .type-selector.active.child {}

        .download {
            display: flex;
            border: 1px solid #f1f1f1;
            border-collapse: collapse;
            display: none;
        }
        .download.active{
          display: flex;
        }

        .download>span {
            width: calc(100% - 120px);
            padding: 10px 20px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;

            font-weight: 600;

        }

        .download>a {
            width: 120px;
            background: var(--color-blue-alt);
            color: white !important;
            font-weight: 600;
            padding: 10px 20px;
            text-decoration: none;
            font-size: .9rem;
        }

        @media (max-width:425px){
          .type{
            position: fixed;
            bottom:0px;
            left: 0px;
            right: 0px;
            height: 0px;
            min-height: auto;
            overflow: hidden;
          }

          .download.active{
            display: block;
          }
          .download>span{
            display: block;
            padding: 10px;
            font-size: 0.9rem;

          }
          .download>a{
            display:inline-block;
            padding: 5px 10px;
            width:auto;
            margin:0px 10px 10px 10px;
            font-size: 0.9rem;

          }
        }

    </style>
@endsection
@section('content')
    <div id="single-page">
        <div class="jumbo">
            <a class="link" href="/">Home</a>
            <span class="link">Downloads</span>
        </div>
        <div class="content">
            <div class="container">
                <div class="row">
                    <div class="col-md-4">
                        <div class="type shadow">
                            <div class="type-selector active" data-type="0">All</div>
                            @foreach ($types as $type)
                                @if ($type->childs->count() > 0)
                                    <div class="type-selector" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#child-{{ $type->id }}" data-type="{{ $type->id }}"
                                        data-child="{{ $type->childs->pluck('id') }}">
                                        <span>
                                            {{ $type->name }}
                                        </span>
                                        <i class="fas fa-caret-right"></i>
                                    </div>
                                    <div class="shadow collapse ms-3" id="child-{{ $type->id }}">

                                        @foreach ($type->childs as $child)
                                            <div class="type-selector child" data-parent="{{ $type->id }}"
                                                data-type="{{ $child->id }}">{{ $child->name }}</div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="type-selector" data-type="{{ $type->id }}">{{ $type->name }}</div>
                                @endif
                            @endforeach
                        </div>

                    </div>
                    <div class="col-md-8">
                        <div class="data shadow ">
                            <div class="search py-3">
                                <div class="row m-0">
                                    <div class="col-md-6">
                                        <input type="text" id="search" class="form-control">
                                    </div>
                                </div>
                            </div>
                            @foreach ($downloads as $download)
                                <div class="download active type-0 type-{{ $download->download_type_id }}"
                                    data-title="{{ $download->title }}">
                                    <span class="name">
                                        {{ $download->title }}
                                    </span>
                                    <a target="_blank" download="download" href="{{ asset($download->file) }}">
                                        Download
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')


    <script>
        var types = [0];
        $(function() {
            $('.type-selector').click(function(e) {
                e.preventDefault();
                $types = [];
                $('#search').val('');
                $('.type-selector').removeClass('active');
                $('.download').removeClass('active');

                $types.push(this.dataset.type);
                if (this.dataset.child != undefined) {
                    types = JSON.parse(this.dataset.child);
                    types.forEach(type => {
                        $types.push(type);
                    });
                }

                $types.forEach($type => {
                    $('.download.type-' + $type).addClass('active');
                });


                $(this).addClass('active');
                let parent = this.dataset.parent;
                $('[data-bs-target="#child-' + parent + '"]').addClass('active');
            });

        });
    </script>
@endsection
