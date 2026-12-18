@if ($news->isNotEmpty())
<div class="section bg-grey">
    <div class="t2-head">
        <span class="t2-eyebrow"><i class="fas fa-book-open"></i> School Diary</span>
        <div class="title">Latest <span class="t2-acc">News</span></div>
        <span class="divider"></span>
        @if (!empty($setting->news))<div class="desc">{{$setting->news}}</div>@endif
    </div>
    <div class="row mt-4 g-4">
        @foreach ($news as $singleNews)
            <div class="col-md-4 col-12">
                <a class="block t2-card" href="{{route('page',['id'=>$singleNews->id])}}">
                    <div class="image t2-news-img">
                        <img src="{{asset($singleNews->image)}}" alt="">
                        <span class="t2-news-date"><i class="far fa-calendar-alt"></i> {{$singleNews->created_at->format('d M, Y')}}</span>
                    </div>
                    <div class="block-desc px-3 py-3">
                        <div class="t2-meta">
                            <span><i class="fas fa-calendar-alt"></i> {{$singleNews->created_at->format('jS M, Y')}}</span>
                        </div>
                        <h5>{{$singleNews->title}}</h5>
                        <p>{{$singleNews->short_desc}}</p>
                        <span class="t2-join-btn">Read More <i class="fas fa-arrow-right"></i></span>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
    <div class="text-center mt-4">
        <a class="t2-btn-outline" href="{{ route('page.type', ['type' => 'news']) }}">View All News <i class="fas fa-arrow-right"></i></a>
    </div>
</div>
@endif
