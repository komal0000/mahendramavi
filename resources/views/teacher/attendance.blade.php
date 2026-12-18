@extends('admin.layout.app')
@section('s-title')
    <li class="breadcrumb-item active">My Attendance</li>
@endsection
@section('css')
<style>
    td, th { text-align: center !important; border: 1px solid #b8b8b8 !important; padding: 10px !important; }
    .att-check { width: 26px; height: 26px; vertical-align: middle; cursor: pointer; }
    .att-cell-label { display: inline-flex; align-items: center; gap: 8px; min-height: 44px; padding: 4px 10px; cursor: pointer; font-weight: 600; }
    .sticky-save { position: sticky; bottom: 0; z-index: 5; background: #fff; border-top: 1px solid #dee2e6; padding: 10px 0; margin-top: 10px; }
    @media (max-width: 767px) {
        .page-content { padding: 10px !important; }
        .card-body { padding: 14px !important; }
    }
</style>
@endsection
@section('content')
    @php
        try { $bsDateLabel = \App\Services\NepaliCalendar::formatBs($date); } catch (\Throwable $e) { $bsDateLabel = null; }
        $bsHolidayLabel = null;
        if ($holiday) { try { $bsHolidayLabel = \App\Services\NepaliCalendar::formatBs($holiday->date->format('Y-m-d')); } catch (\Throwable $e) {} }
    @endphp
    @if (session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif

    @if ($holiday)
        <div class="alert alert-warning">📅 Holiday: <strong>{{ $holiday->name }}</strong> — {{ $holiday->date->format('Y-m-d') }}@if ($bsHolidayLabel) ({{ $bsHolidayLabel }})@endif
            <span class="text-muted">(attendance may still be recorded)</span>
        </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <h5 class="mb-2 mb-md-0">Student Attendance <span class="text-muted">(only your assigned classes)</span></h5>
                <a class="btn btn-sm btn-outline-primary" href="{{ route('teacher.my-attendance.index') }}">← My Attendance</a>
            </div>

            @if ($classes->isEmpty())
                <div class="alert alert-info mt-3">No class is assigned to you yet. Please ask the administrator to assign a class.</div>
            @else
                <form method="POST" action="{{ route('teacher.attendance.index') }}" class="mt-3">
                    @csrf
                    <div class="row">
                        <div class="col-12 col-md-4 mb-3">
                            <label>Date</label>
                            @include('partials.date-picker', ['id' => 'class-date', 'value' => $date])
                        </div>
                        <div class="col-12 col-md-4 mb-3">
                            <label>Class</label>
                            <select name="class" class="form-control" required>
                                <option value="">Select class</option>
                                @foreach ($classes as $class)
                                    <option value="{{ $class['key'] }}" {{ $selectedClass === $class['key'] ? 'selected' : '' }}>{{ $class['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-4 mb-3 d-flex align-items-end">
                            <button class="btn btn-primary btn-block d-md-inline-block">Load Students</button>
                        </div>
                    </div>
                </form>
            @endif

            @if ($students !== null)
                @if (count($students) === 0)
                    <div class="alert alert-warning mt-3">No students found for this class/date.</div>
                @else
                    <form method="POST" action="{{ route('teacher.attendance.students') }}" class="mt-3">
                        @csrf
                        <input type="hidden" name="date" value="{{ $date }}">
                        <input type="hidden" name="class" value="{{ $selectedClass }}">
                        <div class="table-responsive">
                            <table class="table table-bordered w-100 mb-0">
                                <tr><th style="width:70px">Roll</th><th>Name</th><th style="width:150px">Present</th></tr>
                                @foreach ($students as $student)
                                    <tr>
                                        <td>{{ $student->rollno }}</td>
                                        <td style="text-align:left !important">{{ $student->name }}</td>
                                        <td>
                                            <span class="att-cell-label">
                                                <input type="checkbox" class="att-check" id="std-check-{{ $student->id }}" name="std_{{ $student->id }}" value="1"
                                                       {{ !empty($attendances[$student->id]) ? 'checked' : '' }}>
                                                <label class="mb-0" for="std-check-{{ $student->id }}">Present</label>
                                            </span>
                                            <input type="hidden" name="std[]" value="{{ $student->id }}">
                                        </td>
                                    </tr>
                                @endforeach
                            </table>
                        </div>
                        <div class="sticky-save">
                            <button class="btn btn-primary btn-lg btn-block d-md-inline-block">Save Student Attendance</button>
                            <div class="text-muted mt-1">Date: {{ $date }}@if ($bsDateLabel) ({{ $bsDateLabel }})@endif</div>
                        </div>
                    </form>
                @endif
            @endif
        </div>
    </div>
@endsection
