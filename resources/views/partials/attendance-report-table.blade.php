@php
    $rows = $report['rows'] ?? [];
    $dates = $report['dates'] ?? [];
    $matrix = $report['matrix'] ?? [];
    $showDaily = ($showDaily ?? false) && count($dates) > 0 && count($dates) <= 31;
    try { $rangeBs = \App\Services\NepaliCalendar::formatBs($report['from']) . ' – ' . \App\Services\NepaliCalendar::formatBs($report['to']); } catch (\Throwable $e) { $rangeBs = null; }
@endphp

<p class="text-muted">
    Period: <strong>{{ $report['from'] }} – {{ $report['to'] }}</strong>
    @if ($rangeBs) ({{ $rangeBs }}) @endif
    · Working days: <strong>{{ $report['working_days'] }}</strong>
    · Records: <strong>{{ count($rows) }}</strong>
</p>

<div class="table-responsive">
    <table class="table table-bordered table-sm w-100">
        <thead>
            <tr>
                <th>#</th><th>Name</th>
                <th>{{ ($type ?? 'student') === 'teacher' ? 'Email' : 'Roll No' }}</th>
                <th>Class</th><th>Present</th><th>Absent</th><th>Marked Days</th><th>Working Days</th><th>Present %</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($rows as $i => $row)
            <tr>
                <td>{{ $i + 1 }}</td><td style="text-align:left">{{ $row['name'] }}</td>
                <td>{{ ($type ?? 'student') === 'teacher' ? $row['email'] : $row['rollno'] }}</td>
                <td>{{ $row['class'] }}</td><td>{{ $row['present'] }}</td><td>{{ $row['absent'] }}</td>
                <td>{{ $row['marked_days'] }}</td><td>{{ $row['working_days'] }}</td><td>{{ $row['percentage'] }}%</td>
            </tr>
        @empty
            <tr><td colspan="9" class="text-center text-muted">No records in this period/filter.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

@if ($showDaily)
    <h6 class="mt-4">Daily Register</h6>
    <div class="table-responsive">
        <table class="table table-bordered table-sm w-100">
            <thead>
                <tr><th>Name</th>
                @foreach ($dates as $d)<th title="{{ $d }}">{{ \Carbon\Carbon::parse($d)->format('d') }}</th>@endforeach
                </tr>
            </thead>
            <tbody>
            @foreach ($rows as $row)
                <tr>
                    <td style="text-align:left">{{ $row['name'] }}</td>
                    @foreach ($dates as $d)
                        <td>{{ !isset($matrix[$row['id']][$d]) ? '–' : ($matrix[$row['id']][$d] ? 'P' : 'A') }}</td>
                    @endforeach
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <p class="text-muted">P = Present, A = Absent, – = not marked. Column header is the day of month; full dates in the period above.</p>
@elseif (($showDaily ?? false) && count($dates) > 31)
    <p class="text-muted">Daily register hidden for ranges over 31 working days — narrow the period to view it.</p>
@endif
