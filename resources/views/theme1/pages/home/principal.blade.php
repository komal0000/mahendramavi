@if (!empty($principal))
    @php $desc = json_decode($principal->desc ?? ''); @endphp
    <div class="section text-center">
        <div class="title">Message from the Principal</div>
        <span class="divider"></span>
        <br>
        <div class="row mt-4 text-start align-items-center">
            @if (!empty($principal->image))
                <div class="col-md-3 col-12 text-center mb-4 mb-md-0">
                    <img class="w-100 shadow" style="border-radius:10px" src="{{ asset($principal->image) }}" alt="">
                </div>
            @endif
            <div class="col-md-9 col-12">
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
                <a href="{{ route('page', ['id' => $principal->id]) }}">Read More <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
    </div>
@endif
