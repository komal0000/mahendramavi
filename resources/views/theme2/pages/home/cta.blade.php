<div class="t2-cta-band">
    <div class="t2-cta-in">
        <div>
            <span class="t2-eyebrow"><i class="fas fa-book-open"></i> Admissions</span>
            <div class="t2-cta-title">Admissions <span class="t2-acc">Open</span> — Apply Today</div>
            <p class="t2-cta-text">
                {{ $setting->event ?? 'Visit the school office or contact us to start your admission process for the new academic session.' }}
            </p>
        </div>
        <div class="t2-cta-actions">
            <a class="t2-apply" href="{{ route('contact') }}"><i class="fas fa-pen"></i> Apply Now</a>
            @if ($phone = getSetting('top_phone', true))
                <a class="t2-cta-call" href="tel:{{ $phone }}"><i class="fas fa-phone-alt"></i> {{ $phone }}</a>
            @endif
        </div>
    </div>
</div>
