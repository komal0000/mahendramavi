@if ($alumni->isNotEmpty())
<div class="section bg-grey">
    <div class="t2-head">
        <span class="t2-eyebrow"><i class="fas fa-book-open"></i> Our Alumni</span>
        <div class="title">Success <span class="t2-acc">Stories</span></div>
        <span class="divider"></span>
        <div class="desc">Our graduates making their mark — where they are now, batch by batch.</div>
    </div>
    <div class="row mt-4 g-4">
        @foreach ($alumni as $alumnus)
            @php $a = json_decode($alumnus->desc ?? ''); @endphp
            <div class="col-md-3 col-6 col-12">
                <a href="{{route('page',['id'=>$alumnus->id])}}" class="block t2-card t2-alumni-card">
                    <div class="image">
                        <img class="w-100" src="{{ asset($alumnus->image) }}" alt="">
                        @if (!empty($a->alu_1))
                            <span class="t2-batch-badge"><i class="fas fa-graduation-cap"></i> {{ $a->alu_1 }}</span>
                        @endif
                    </div>
                    <div class="block-desc px-3 py-3">
                        <h5>{{ $alumnus->title }}</h5>
                        @if (!empty($a->alu_2) || !empty($a->alu_3))
                            <p class="t2-alumni-role">
                                {{ $a->alu_2 ?? '' }}@if (!empty($a->alu_2) && !empty($a->alu_3)) <span>at</span> @endif{{ $a->alu_3 ?? '' }}
                            </p>
                        @endif
                        @if (!empty($a->alu_4))
                            <p class="t2-alumni-loc"><i class="fas fa-map-marker-alt"></i> {{ $a->alu_4 }}</p>
                        @endif
                        <p>{{ $alumnus->short_desc }}</p>
                        <span class="span">View Profile <i class="fas fa-arrow-right"></i></span>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
    <div class="text-center mt-4">
        <a class="t2-btn-outline" href="{{ route('alumni') }}">View All Alumni <i class="fas fa-arrow-right"></i></a>
    </div>
</div>
@endif
