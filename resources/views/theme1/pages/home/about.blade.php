<div class="section text-center">
    <div class="title">About Us</div>
    <span class="divider"></span>
    <br>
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
        <!-- <hr class="mt-1"> -->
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