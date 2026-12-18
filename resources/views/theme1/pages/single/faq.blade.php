@extends('theme1.app')
@section('style')
    <style>
        
        .q {
            color: #38618b;
            font-weight: 600;
            font-size: 19px;
            margin-top: 20px;
        }
        .other {
            color: #38618b;
            font-weight: 600;
            font-size: 16px;
            padding: 10px;
            border-bottom:1px solid #ebebeb;
            display: block;
            text-decoration: none;
        }

        .a {
            font-size: 16px;
            color: #626262;
            font-weight: 600;
            text-indent: 20px;
        }
       
    </style>
@endsection
@section('content')
    <div id="single-page">
        <div class="jumbo-holder">
            <div class="jumbo">
                <a class="link" href="/">Home</a>
                <span class="link">FAQS</span>
              </div>
        </div>
        <div class="container">
            <div class="content">

                <div class="row">
                    <div class="col-md-7">
                         <div class="q">
                             <strong>
                                 Q.
                             </strong>
                             {{$faq->q}}
                         </div>
                         <div class="a">
                             {!! $faq->a !!}
                         </div>
                    </div>
                    <div class="col-md-5">
                        <div class="title after">
                             Other Questions
                        </div>
                        @foreach ($faq->other() as $other)
                            <a target="_blank" class="other" href="{{route('faq',['faq'=>$other->id])}}">{{$other->q}}</a>
                        @endforeach
                    </div>
                </div>
                
            </div>
            
          
        </div>
    </div>
@endsection
@section('script')
@endsection
