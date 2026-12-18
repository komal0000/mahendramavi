@extends('front.app')
@section('style')
<style>
  /* //TODO add to style */
  .member{
    display: block;
    color: inherit;
    text-decoration: none;
    position: relative;
    overflow: hidden;
    height: 100%;
  }
  .member>img{
    transition: 1s all;
  }
  .member:hover>img{
    transform: scale(1.1);
  }
  .member-desc{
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

  .btn-yellow,.btn-yellow:hover{
    background-color: var(--color-yellow-lite);
    color:white;
    font-weight: 500;
    min-width: 150px;
  }
</style>
@endsection
@section('content')
    <div id="single-page">
        <div class="jumbo">
            <a class="link" href="/">Home</a>
            <span class="link">Teams</span>
        </div>
        <div class="content">
            <div class="container">
              @foreach ($types   as $type)
              <div class="mb-4">

                <h3 class="text-center fw-bolder">
                  {{$type->name}}
                </h3>
                <div>
                    <div class="row">
                        @foreach ($type->minPeople()  as $member)
                            <div class="col-md-3 ">
                              <a class="shadow member" >
                                <img src="{{asset($member->image)}}" class="w-100" alt="">
                                <div class="member-desc">
                                  <strong>
                                    {{$member->name}} 
                                  </strong>
                                  <br>
                                    {{$member->designation}}
                                </div>
                              </a>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="my-3 text-center">
                  <a href="{{route('team',['id'=>$type->id])}}" class="btn btn-yellow">
                    View All Members
                  </a>
                </div>
              </div>
              @endforeach
            </div>
        </div>
    </div>
@endsection
@section('script')


@endsection
