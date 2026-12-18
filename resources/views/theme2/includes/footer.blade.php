@php
    $footer1 = getSetting('footer1') ?? (object) ['desc' => '', 'links' => [], 'title' => ''];
    $footer2 = getSetting('footer2') ?? [];
    $footer3 = getSetting('footer3') ?? [];
    $footer4 = getSetting('footer4', true) ?? '';
@endphp
<div class="t2-footer">
    <div class="t2-footer-inner">
        <div class="row g-4">
            <div class="col-md-3">
                <div class="t2-footer-col">
                    <div class="title">About {{ $footer1->title }}</div>
                    <div class="inner">
                        <div>{{ $footer1->desc }}</div>
                        <ul class="mt-3">
                            @foreach ($footer1->links as $link)
                                <li><a href="{{ $link->link }}">{{ $link->title }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="t2-footer-col">
                    <div class="title">Quick Links</div>
                    <div class="inner">
                        <ul>
                            @foreach ($footer2 as $link)
                                <li><a href="{{ $link->link }}">{{ $link->title }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="t2-footer-col">
                    <div class="title">Important Links</div>
                    <div class="inner">
                        <ul>
                            @foreach ($footer3 as $link)
                                <li><a href="{{ $link->link }}">{{ $link->title }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="t2-footer-col">
                    <div class="title">Our Location</div>
                    <div class="t2-footer-map">
                        <iframe src="https://maps.google.com/maps?q={{ $footer4 }}&t=&z=13&ie=UTF8&iwloc=&output=embed" frameborder="0" scrolling="no" marginheight="0" marginwidth="0"></iframe>
                    </div>
                </div>
            </div>
        </div>
        <div class="t2-footer-bottom">
            <div class="social-links d-flex justify-content-center justify-content-md-start align-items-center">
                @includeIf('front.layout.social')
            </div>
            @includeIf('front.layout.copy')
        </div>
    </div>
</div>
