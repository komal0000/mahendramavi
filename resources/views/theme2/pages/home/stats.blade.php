@php $visibleStats = collect($stats ?? [])->filter(fn ($s) => ($s['count'] ?? 0) > 0); @endphp
@if ($visibleStats->isNotEmpty())
<div class="t2-stats-band">
    <div class="t2-stats-row">
        @foreach ($visibleStats as $stat)
            <div class="t2-stat">
                <span class="t2-stat-icon"><i class="fas {{ $stat['icon'] }}"></i></span>
                <strong class="t2-stat-num" data-count="{{ $stat['count'] }}">0</strong>
                <p>+ {{ $stat['label'] }}</p>
            </div>
        @endforeach
    </div>
</div>
@endif
