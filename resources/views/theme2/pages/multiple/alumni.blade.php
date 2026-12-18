@extends('theme2.app')
@section('content')
    <div id="single-page">
        <div class="jumbo-holder">
            <div class="jumbo">
                <a class="link" href="/">Home</a>
                <span class="link">Alumni</span>
            </div>
        </div>
        <div class="content t2-alumni-page">
            <div class="container">
                <div class="t2-head">
                    <span class="t2-eyebrow">Our Alumni</span>
                    <div class="title">Alumni Success Stories</div>
                    <span class="divider"></span>
                    <div class="desc">Where our graduates are now — their current roles, organizations and journeys.</div>
                </div>

                @if (!empty($batches) && $batches->isNotEmpty())
                    <div class="t2-batch-filter">
                        <a href="{{ route('alumni') }}" class="t2-batch-chip {{ empty(request('batch')) ? 'active' : '' }}">All Batches</a>
                        @foreach ($batches as $batch)
                            <a href="{{ route('alumni', ['batch' => $batch]) }}" class="t2-batch-chip {{ request('batch') === $batch ? 'active' : '' }}">{{ $batch }}</a>
                        @endforeach
                    </div>
                @endif

                <div id="alumniGrid" data-next-page="{{ $data->currentPage() + 1 }}" data-has-more="{{ $data->hasMorePages() ? '1' : '0' }}">
                    @include('theme2.pages.multiple._alumni_cards')
                </div>

                <div id="alumniSentinel"></div>
                <div id="alumniLoader" class="t2-alumni-loader" style="display:none">
                    <i class="fas fa-circle-notch fa-spin"></i> Loading more alumni…
                </div>
                <p id="alumniEnd" class="text-center text-grey py-3" style="display:none">No more alumni to show.</p>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        (function () {
            var grid = document.getElementById('alumniGrid');
            if (!grid) return;
            var sentinel = document.getElementById('alumniSentinel');
            var loader = document.getElementById('alumniLoader');
            var end = document.getElementById('alumniEnd');
            var page = parseInt(grid.getAttribute('data-next-page'), 10) || 2;
            var hasMore = grid.getAttribute('data-has-more') === '1';
            var loading = false;
            var batch = new URLSearchParams(location.search).get('batch');

            function loadMore() {
                if (loading || !hasMore) return;
                loading = true;
                loader.style.display = 'block';
                var url = '{{ route('alumni.load') }}?page=' + page + (batch ? '&batch=' + encodeURIComponent(batch) : '');
                fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                    .then(function (r) {
                        hasMore = r.headers.get('X-Has-More') === '1';
                        return r.text();
                    })
                    .then(function (html) {
                        if (html.trim()) {
                            grid.insertAdjacentHTML('beforeend', html);
                        }
                        page++;
                        if (!hasMore) {
                            end.style.display = 'block';
                            observer.disconnect();
                        }
                    })
                    .catch(function () { /* network hiccup: user can scroll again to retry */ })
                    .finally(function () {
                        loading = false;
                        loader.style.display = 'none';
                    });
            }

            var observer = new IntersectionObserver(function (entries) {
                if (entries[0].isIntersecting) loadMore();
            }, { rootMargin: '400px' });

            if (sentinel) observer.observe(sentinel);
            if (!hasMore && grid.querySelector('.t2-alumni-col')) {
                end.style.display = 'block';
            }
        })();
    </script>
@endsection
