@extends('front.app')
@section('style')
    <style>
        .gmap_canvas1,
        #gmap_canvas1 {
            height: 350px;
            width: 100%;
        }

        .contact-header {
            color: #626262;
            font-weight: 700;
            font-size: 19px;
        }

        .contact-holder {
            display: flex;
        }

        .contact-logo {
            color: #38618b;
            font-weight: 600;
            font-size: 30px;
            padding: 5px 10px;
            display: inline-flex;
            align-items: center;
        }

        .contact-logo-sm {
            color: #38618b;
            font-weight: 600;
            font-size: 20px;
            padding: 5px 10px;
            display: inline-flex;
            align-items: center;
        }

        .contact-text {
            font-size: 16px;

            color: #38618b;
            font-weight: 600;
        }

        .contact-text>a {
            color: #38618b;
            font-weight: 600;
            text-decoration: none
        }

        .col-md-4 {
            border-bottom: #ebebeb 1px solid;
            border-left: #ebebeb 1px solid;

        }

        .col-md-4:first-child {
            border-left: none;
        }

        .contact-title {
            color: #39628c;
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 20px;
            margin-top: 30px;
        }

        .contact-title-sm {
            color: #626262;
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 0px;
            margin-top: 20px;
        }

        .nb {
            border-left: none !important;
        }

        .single-faq {
            background: #39628c;
            color: white;
            display: block;
            padding: 10px;
            text-decoration: none;
            border-bottom: 1px white solid;
        }

        .single-faq:hover {
            text-decoration: underline;
            color: white;
        }

        .form-group{
            padding-bottom: 10px;
        }

        label{
            font-weight: 600;
            padding-bottom: 5px;
        }
        label.required::after{
            content: '*';
            color: red;
        }
    </style>
@endsection
@section('content')
    <div id="single-page">
        <div class="w-100">
            <div class="gmap_canvas1">
                <iframe id="gmap_canvas1"
                    src="https://maps.google.com/maps?q={{ $data->map }}&t=&z=13&ie=UTF8&iwloc=&output=embed"
                    frameborder="0" scrolling="no" marginheight="0" marginwidth="0"></iframe>
            </div>
        </div>
        <div class="container">
            <div class="py-4">
                <h4 class="contact-title">
                    Contact Us
                </h4>
                <div class="row">
                    <div class="col-md-4 py-3">
                        <div class="contact-holder">
                            <div class="contact-logo">
                                <i class="fas fa-mobile-alt"></i>
                            </div>
                            <div class="contact-inner">
                                <div class="contact-header">Give us a call</div>
                                <div class="contact-text">
                                    <a href="tel:{{ $data->phone }}">{{ $data->phone }}</a>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="col-md-4 py-3">
                        <div class="contact-holder">
                            <div class="contact-logo">
                                <i class="fas fa-envelope-open-text"></i>
                            </div>
                            <div class="contact-inner">
                                <div class="contact-header">Send us an email</div>
                                <div class="contact-text">
                                    <a href="mailto:{{ $data->email }}">{{ $data->email }}</a>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="col-md-4 py-3">
                        <div class="contact-holder">
                            <div class="contact-logo">
                                <i class="fas fa-map-marked"></i>
                            </div>
                            <div class="contact-inner">
                                <div class="contact-header">Come see us</div>
                                <div class="contact-text">
                                    <div>
                                        {!! $data->addr !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @foreach ($data->others as $other)
                <div class="py-2">
                    <h4 class="contact-title-sm">
                        {{ $other->name }} ({{ $other->designation }})
                    </h4>
                    <div class="row">
                        <div class="col-md-4 py-3">
                            <div class="contact-holder">
                                <div class="contact-logo-sm">
                                    <i class="fas fa-mobile-alt"></i>
                                </div>
                                <div class="contact-inner">
                                    <div class="contact-text">
                                        <a href="tel:{{ $other->phone }}">{{ $other->phone }}</a>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="col-md-4 py-3">
                            <div class="contact-holder">
                                <div class="contact-logo-sm">
                                    <i class="fas fa-envelope-open-text"></i>
                                </div>
                                <div class="contact-inner">
                                    <div class="contact-text">
                                        <a href="mailto:{{ $other->email }}">{{ $other->email }}</a>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="col-md-4 py-3 nb">
                            <div class="contact-holder"></div>
                        </div>

                    </div>
                </div>
            @endforeach
            <div class="div py-2">
                <div class="row">
                    <div class="col-md-5">
                        <div class="contact-title">
                            FAQS
                        </div>

                        <div class="faqs">
                            @foreach ($faqs as $faq)

                                <a target="_blank" class="single-faq"
                                    href="{{ route('faq', ['faq' => $faq->id]) }}">{{ $faq->q }}</a>
                            @endforeach
                        </div>
                    </div>
                    <div class="col-md-7">
                        <div class="contact-title">
                            Drop Us A Message
                        </div>
                        <div class="contact-text" style="color: #626262;">
                            ​If you’ve got questions, we would love to answer them. Or perhaps some suggestions? We would
                            love to hear them!
                        </div>
                        <div class="py-3">
                            <form action="" accept-charset="utf-8" id="contact_form"
                                method="post">
                                @csrf
                                <div class="row">
                                    <div class="col-md-5 form-group">
                                        <label for="name" class="required">Name</label>
                                        <input type="text" name="name" required class="form-control">
                                    </div>
                                    <div class="col-md-7 form-group">
                                        <label for="email">Email </label>
                                        <input type="email" name="email" class="form-control">
                                    </div>
                                    <div class="col-md-12 form-group">
                                        <label for="subject"  class="required">Subject </label>
                                        <input type="text" name="subject" required class="form-control">
                                    </div>
                                    <div class="col-md-12 form-group">
                                        <label for="msg">Message</label>
                                        <textarea rows="8" cols="50" name="msg" class="form-control"></textarea>
                                    </div>
                                    <div class="col-md-12 form-group text-right form-submit">
                                        <button class="btn btn-primary" type="submit">Submit</button>
                                    </div>
                                </div>
                                
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
@endsection
