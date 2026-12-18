@extends('theme2.app')
@section('content')
    <div id="single-page">
        <div class="jumbo-holder">
            <div class="jumbo">
                <a class="link" href="/">Home</a>
                <span class="link">Contact Us</span>
            </div>
        </div>
        <div class="content">
            <div class="container">
                <div class="t2-head">
                    <span class="t2-eyebrow"><i class="fas fa-book-open"></i> Contact Us</span>
                    <div class="title">Get In <span class="t2-acc">Touch</span></div>
                    <span class="divider"></span>
                    <div class="desc">We would love to hear from you — questions, admissions or suggestions.</div>
                </div>

                <div class="row g-4 mt-2">
                    <div class="col-md-4">
                        <div class="t2-info-card">
                            <span class="t2-info-icon"><i class="fas fa-phone-alt"></i></span>
                            <h5>Call Us</h5>
                            <a href="tel:{{ $data->phone }}">{{ $data->phone }}</a>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="t2-info-card">
                            <span class="t2-info-icon"><i class="fas fa-envelope-open-text"></i></span>
                            <h5>Email Us</h5>
                            <a href="mailto:{{ $data->email }}">{{ $data->email }}</a>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="t2-info-card">
                            <span class="t2-info-icon"><i class="fas fa-map-marked-alt"></i></span>
                            <h5>Visit Us</h5>
                            <div>{!! $data->addr !!}</div>
                        </div>
                    </div>
                </div>

                @foreach ($data->others as $other)
                    <div class="t2-info-card t2-other-contact">
                        <h5>{{ $other->name }} ({{ $other->designation }})</h5>
                        <div class="t2-meta" style="justify-content:center">
                            <span><i class="fas fa-phone-alt"></i> <a href="tel:{{ $other->phone }}">{{ $other->phone }}</a></span>
                            <span><i class="fas fa-envelope"></i> <a href="mailto:{{ $other->email }}">{{ $other->email }}</a></span>
                        </div>
                    </div>
                @endforeach

                <div class="row g-4 mt-4">
                    <div class="col-md-5">
                        <div class="t2-faq-side">
                            <div class="t2-head t2-head-left" style="margin-bottom:14px">
                                <span class="t2-eyebrow"><i class="fas fa-book-open"></i> FAQs</span>
                                <div class="title" style="font-size:30px">Common <span class="t2-acc">Questions</span></div>
                                <span class="divider"></span>
                            </div>
                            @foreach ($faqs as $faq)
                                <a target="_blank" class="t2-faq-link" href="{{ route('faq', ['faq' => $faq->id]) }}"><i class="fas fa-question-circle"></i> {{ $faq->q }}</a>
                            @endforeach
                        </div>
                    </div>
                    <div class="col-md-7">
                        <div class="t2-form-card">
                            @if (session('message'))
                                <div class="alert alert-success" role="alert">{{ session('message') }}</div>
                            @endif
                            @if ($errors->any())
                                <div class="alert alert-danger" role="alert">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            <form action="{{ route('contact.submit') }}" accept-charset="utf-8" id="contact_form" method="post">
                                @csrf
                                <input type="hidden" name="form_token" value="{{ $contactToken }}">
                                <div class="d-none" aria-hidden="true">
                                    <input type="text" name="website_url" tabindex="-1" autocomplete="off">
                                </div>
                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <label for="name" class="required">Name</label>
                                        <input type="text" name="name" id="name" value="{{ old('name') }}" required class="form-control" placeholder="Your Name">
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label for="email">Email</label>
                                        <input type="email" name="email" id="email" value="{{ old('email') }}" class="form-control" placeholder="Your Email">
                                    </div>
                                    <div class="col-md-12 form-group">
                                        <label for="subject" class="required">Subject</label>
                                        <input type="text" name="subject" id="subject" value="{{ old('subject') }}" required class="form-control" placeholder="Your Subject">
                                    </div>
                                    <div class="col-md-12 form-group">
                                        <label for="msg">Message</label>
                                        <textarea rows="6" name="msg" id="msg" class="form-control" placeholder="Write Your Message">{{ old('msg') }}</textarea>
                                    </div>
                                    @if (config('services.turnstile.site_key'))
                                        <div class="col-md-12 form-group">
                                            <div class="cf-turnstile" data-sitekey="{{ config('services.turnstile.site_key') }}"></div>
                                        </div>
                                    @endif
                                    <div class="col-md-12 form-group text-right form-submit">
                                        <button class="t2-apply" type="submit"><i class="fas fa-paper-plane"></i> Send Message</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="gmap_canvas1 t2-map mt-5">
                    <iframe id="gmap_canvas1" src="https://maps.google.com/maps?q={{ $data->map }}&t=&z=13&ie=UTF8&iwloc=&output=embed" frameborder="0" scrolling="no" marginheight="0" marginwidth="0"></iframe>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    @if (config('services.turnstile.site_key'))
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @endif
@endsection
