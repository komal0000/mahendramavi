@if ($abouts->isNotEmpty())
<div class="section">
    <div class="row align-items-center g-5">
        <div class="col-md-7 col-12">
            <div class="t2-head t2-head-left">
                <span class="t2-eyebrow"><i class="fas fa-book-open"></i> About Us</span>
                <div class="title">About Our <span class="t2-acc">School</span></div>
                <span class="divider"></span>
            </div>
            <div class="about-tabs">
                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    @php  $i=0; @endphp
                    @foreach ($setting->about_title as $title)
                        <li class="nav-item" role="presentation">
                            <button class="nav-link {{$i++==0?'active':''}}" id="about-tab" data-bs-toggle="tab"
                                data-bs-target="#about-{{ $title->id }}" type="button" role="tab"
                                aria-controls="about" aria-selected="true">{{ $title->title }}</button>
                        </li>
                    @php  $i+=1; @endphp
                    @endforeach
                </ul>
                <div class="tab-content" id="myTabContent">
                    @foreach ($abouts as $key => $about)
                        <div class="tab-pane fade show {{ $key == 0 ? 'active' : '' }}" id="about-{{ $about->id }}"
                            role="tabpanel" aria-labelledby="about-{{ $about->id }}-tab">
                            <p class="content">
                                {{ $about->short_desc }}
                            </p>
                            <div class="view-detail">
                                <a href="{{ route('page', ['id' => $about->id]) }}">Read More</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        @php $aboutImage = $abouts->firstWhere('image'); @endphp
        @if (!empty($aboutImage))
            <div class="col-md-5 col-12 t2-about-media">
                <img class="t2-about-img" src="{{ asset($aboutImage->image) }}" alt="">
                <div class="t2-about-badge">
                    <i class="fas fa-award"></i>
                    <span>{{ $aboutImage->title }}</span>
                </div>
            </div>
        @endif
    </div>
</div>
@endif
