@extends('admin.layout.app')
@section('s-title')
    <li class="breadcrumb-item active">My Attendance</li>
@endsection
@section('css')
<style>
    .att-check { width: 26px; height: 26px; vertical-align: middle; cursor: pointer; }
    .att-cell-label { display: inline-flex; align-items: center; gap: 8px; min-height: 44px; padding: 4px 10px; cursor: pointer; font-weight: 600; }
    @media (max-width: 767px){ .page-content{ padding:10px !important; } .card-body{ padding:14px !important; } }
</style>
@endsection
@section('content')
    @php
        try { $bsDateLabel = \App\Services\NepaliCalendar::formatBs($date); } catch (\Throwable $e) { $bsDateLabel = null; }
        $bsHolidayLabel = null;
        if ($holiday) { try { $bsHolidayLabel = \App\Services\NepaliCalendar::formatBs($holiday->date->format('Y-m-d')); } catch (\Throwable $e) {} }
    @endphp
    @if (session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <h5 class="mb-2 mb-md-0">My Attendance</h5>
                <a class="btn btn-sm btn-outline-primary" href="{{ route('teacher.attendance.index') }}">Student Attendance →</a>
            </div>

            @if ($holiday)
                <div class="alert alert-warning mt-3">📅 Holiday: <strong>{{ $holiday->name }}</strong> — {{ $holiday->date->format('Y-m-d') }}@if ($bsHolidayLabel) ({{ $bsHolidayLabel }})@endif
                    <span class="text-muted">(attendance may still be recorded)</span>
                </div>
            @endif

            <form method="POST" action="{{ route('teacher.attendance.mine') }}" class="mt-3">
                @csrf
                <div class="row">
                    <div class="col-12 col-md-4 mb-3">
                        <label>Date</label>
                        @include('partials.date-picker', ['id' => 'my-date', 'value' => $date])
                    </div>
                    <div class="col-12 col-md-4 mb-3 d-flex align-items-center">
                        <div class="att-cell-label border rounded w-100 justify-content-center">
                            <input type="checkbox" class="att-check" id="my-present-check" name="my_present" value="1"
                                   {{ $myPresent ? 'checked' : '' }}>
                            <label class="mb-0" for="my-present-check">I am present</label>
                        </div>
                    </div>
                    <div class="col-12 col-md-4 mb-3 d-flex align-items-center">
                        <button class="btn btn-primary btn-block d-md-inline-block">Save My Attendance</button>
                    </div>
                </div>
                @if ($myPresent !== null)
                    <small class="text-muted">Currently saved: {{ $myPresent ? 'Present' : 'Absent' }} for {{ $date }}@if ($bsDateLabel) ({{ $bsDateLabel }})@endif</small>
                @endif
            </form>
        </div>
    </div>
@endsection
