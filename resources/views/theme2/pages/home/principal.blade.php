@if (!empty($principal))
    @php $desc = json_decode($principal->desc ?? ''); @endphp
    <div class="section t2-dark-section">
        <div class="t2-head">
            <span class="t2-eyebrow"><i class="fas fa-book-open"></i> Leadership</span>
            <div class="title">Message From <span class="t2-acc">The Principal</span></div>
            <span class="divider"></span>
        </div>
        <div class="row mt-4 align-items-center g-4">
            @if (!empty($principal->image))
                <div class="col-md-3 col-12 text-center">
                    <img class="t2-principal-img" src="{{ asset($principal->image) }}" alt="">
                </div>
            @endif
            <div class="col-md-9 col-12">
                <div class="t2-quote">
                    @if (!empty($principal->short_desc))
                        <p class="fw-semibold text-blue">{{ $principal->short_desc }}</p>
                    @endif
                    @if (!empty($desc->msg_4))
                        <div class="text-grey">{!! \Illuminate\Support\Str::words(strip_tags($desc->msg_4), 60) !!}</div>
                    @endif
                    @if (!empty($desc->msg_1))
                        <div class="mt-3">
                            <strong class="text-blue">{{ $desc->msg_1 }}</strong>
                            @if (!empty($desc->msg_2))<div class="text-grey">{{ $desc->msg_2 }}</div>@endif
                        </div>
                    @endif
                    <a class="t2-link" href="{{ route('page', ['id' => $principal->id]) }}">Read More <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>
@endif
