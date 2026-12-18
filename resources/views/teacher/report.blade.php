@extends('admin.layout.app')
@section('s-title')
    <li class="breadcrumb-item active">Attendance Report</li>
@endsection
@section('css')
<style>
    td, th { text-align: center !important; }
    @media print {
        .page-sidebar, .page-header, .page-footer, .no-print { display: none !important; }
        .page-container { margin: 0 !important; padding: 0 !important; }
        body { background: #fff !important; }
    }
</style>
@endsection
@section('content')
    <div class="card shadow mb-4 no-print">
        <div class="card-body">
            <h5>Attendance Report <span class="text-muted">(your assigned classes)</span></h5>
            @if ($errors->any())<div class="alert alert-danger">{{ implode(' ', $errors->all()) }}</div>@endif

            <form method="GET" action="{{ route('teacher.report.index') }}">
                <div class="row">
                    <div class="col-12 col-md-3 mb-3">
                        <label>From</label>
                        @include('partials.date-picker', ['id' => 'report-from', 'name' => 'from', 'value' => $filters['from']])
                    </div>
                    <div class="col-12 col-md-3 mb-3">
                        <label>To</label>
                        @include('partials.date-picker', ['id' => 'report-to', 'name' => 'to', 'value' => $filters['to']])
                    </div>
                    <div class="col-12 col-md-3 mb-3">
                        <label>Class</label>
                        <select name="level_id" class="form-control">
                            <option value="">All my classes</option>
                            @foreach ($assignedClasses as $class)
                                <option value="{{ $class->level_id }}" {{ (int) ($filters['level_id'] ?? 0) === $class->level_id && empty($filters['section_id']) ? 'selected' : '' }}>{{ $class->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 mb-3">
                        <label class="custom-control custom-control-checkbox">
                            <input type="checkbox" class="custom-control-input" name="daily" value="1" {{ request('daily') ? 'checked' : '' }}>
                            <span class="custom-control-label">Show daily register</span>
                        </label>
                    </div>
                </div>
                <div class="d-flex flex-wrap">
                    <button class="btn btn-primary mr-2 mb-2">Generate Report</button>
                    <a class="btn btn-success mr-2 mb-2" href="{{ route('teacher.report.export', request()->query()) }}">Export CSV</a>
                    <button type="button" class="btn btn-outline-secondary mb-2" onclick="window.print()">Print</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <h5>My Own Attendance ({{ $myTeacherReport['from'] }} – {{ $myTeacherReport['to'] }})</h5>
            @include('partials.attendance-report-table', ['report' => $myTeacherReport, 'type' => 'teacher', 'showDaily' => false])
        </div>
    </div>

    <div class="card shadow">
        <div class="card-body">
            <h5>Student Attendance Report</h5>
            @include('partials.attendance-report-table', ['report' => $report, 'type' => 'student', 'showDaily' => (bool) request('daily')])
        </div>
    </div>
@endsection
