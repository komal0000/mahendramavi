@extends('front.app')
@section('content')
<div id="single-page">
    <div class="jumbo">
      <a class="link" href="/">Home</a>
      <a class="link" href="{{route('page.type',['type'=>$data->type])}}">{{$type[1]}}</a>
      <span class="link">{{$data->title}}</span>
    </div>
    <div class="content">
      <div class="container">
        <div class="row">
          <div class="col-md-8">
            <div class="title p-0">
                {{$data->title}}
            </div>

            <div class="d-block d-md-flex justify-content-between py-1">
              <div class="col-md-4 p-0">
                <span>
                  <span class="text-yellow-lite pe-1">
                    <i class="fas fa-calendar-alt"></i>
                  </span>
                  <span class="">
                      {{$data->created_at->format('jS M, Y')}}

                  </span>
                </span>
              </div>
            </div>
            <div class="py-2">
              @foreach ($data->files as $file)
                <a target="_blank" class="text-yellow-lite fw-bolder" href="{{asset($file->file)}}" class="d-inline-block"> {{$file->title}} <i class=" ms-1 fas fa-download"></i></a>
              @endforeach
            </div>


            <div class="short-desc">
              {{$data->short_desc}}
            </div>




              <div class="desc">
                {!!$data->desc!!}
              </div>
          </div>
          <div class="col-md-4">
            <div class="title after">

              Latest {{$type[1]}}
            </div>
            @includeIf('front.pages.single.page_min')
          </div>
        </div>


      </div>
    </div>
  </div>
@endsection
@section('script')

    <script>
      function resize(ele) {
      let h = $(ele).height();
      let w = $(ele).width();
      let _h = $(ele).parent().height();
      let _w = $(ele).parent().width();
      if (h > 400) {
        $(ele).parent().height("400px");
        let ratio = 400 / h;
        $(ele).height('400px');
        $(ele).width((ratio * w) + 'px');
      }
    }
    $(document).ready(function () {
      resize(document.getElementById('feature-image'));


    });
    </script>


@endsection
