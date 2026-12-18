@if (!empty($notices) && $notices->isNotEmpty())
<div class="section">
    <div class="t2-head">
        <span class="t2-eyebrow"><i class="fas fa-book-open"></i> Notice Board</span>
        <div class="title">Latest <span class="t2-acc">Notices</span></div>
        <span class="divider"></span>
        <div class="desc">Recent updates and announcements from the school.</div>
    </div>
    <div class="t2-notice-list">
        @foreach ($notices as $notice)
            <div class="t2-notice-row">
                <span class="t2-notice-date">
                    <strong>{{ $notice->created_at->format('d') }}</strong>
                    <small>{{ $notice->created_at->format('M Y') }}</small>
                </span>
                <a class="t2-notice-title" href="{{route('page',['id'=>$notice->id])}}">{{$notice->title}}</a>
                <span class="t2-notice-actions">
                    <a href="{{route('page',['id'=>$notice->id])}}"><i class="fas fa-eye"></i> View Notice</a>
                    @if ($notice->files->isNotEmpty())
                        <a target="_blank" href="{{ asset($notice->files->first()->file) }}"><i class="fas fa-download"></i> Download</a>
                    @endif
                </span>
            </div>
        @endforeach
    </div>
    <div class="text-center mt-4">
        <a class="t2-btn-outline" href="{{ route('page.type', ['type' => 'not']) }}">View All Notices <i class="fas fa-arrow-right"></i></a>
    </div>
</div>
@endif
