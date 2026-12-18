@extends('theme1.app')
@section('style')
<style>
  /* //TODO add to style */
  .gallery{
    display: block;
    color: inherit;
    text-decoration: none;
    position: relative;
    overflow: hidden;
    border-radius:10px;
    overflow: hidden;
  }
  .gallery>img{
    transition: 1s all;
  }
  .gallery:hover>img{
    transform: scale(1.1);
  }
  .gallery-desc{
    position: absolute;
    bottom: 0px;
    left:0px;
    right: 0px;
    top:0px;
    padding: 10px 15px;
    font-weight: 500;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    color:white;
    display: flex;
    align-items: flex-end;
    background: rgba(0, 0, 0, 0.2)
  }
  .gallery-holder{
    padding-bottom:20px;

  }

  @media (max-width:426px){
    .gallery-holder{
      padding-bottom:10px;

    }
  }
</style>
@endsection
@section('content')
    <div id="single-page">
      <div class="jumbo-holder">
        <div class="jumbo">
            <a class="link" href="/">Home</a>
            <span class="link">Gallaries</span>
        </div>
      </div>
        <div class="content">
            <div class="container">
                <div class="row">
                    @foreach ($gallaries  as $gallery)
                        <div class="col-md-3 gallery-holder">
                          <a class="shadow gallery" href="{{route('gallery',['id'=>$gallery->id])}}">
                            <img src="{{asset($gallery->icon)}}" class="w-100" alt="">
                            <div class="gallery-desc">
                                {{$gallery->name}}
                            </div>
                          </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')


@endsection
