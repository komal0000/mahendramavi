@extends('theme2.app')
@section('content')
    <div id="single-page">
        <div class="jumbo-holder">
            <div class="jumbo">
                <a class="link" href="/">Home</a>
                <span class="link">FAQs</span>
            </div>
        </div>
        <div class="content">
            <div class="container">
                <div class="row g-4">
                    <div class="col-md-7">
                        <div class="t2-faq-card">
                            <div class="t2-faq-q"><span>Q.</span> {{ $faq->q }}</div>
                            <div class="t2-faq-a">{!! $faq->a !!}</div>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="t2-head t2-head-left">
                            <span class="t2-eyebrow"><i class="fas fa-book-open"></i> FAQs</span>
                            <div class="title" style="font-size:30px">Other <span class="t2-acc">Questions</span></div>
                            <span class="divider"></span>
                        </div>
                        @foreach ($faq->other() as $other)
                            <a target="_blank" class="t2-faq-link" href="{{ route('faq', ['faq' => $other->id]) }}"><i class="fas fa-question-circle"></i> {{ $other->q }}</a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
