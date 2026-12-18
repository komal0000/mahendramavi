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
            <div class="d-flex justify-content-between flex-wrap mb-3">
                <h5 class="mb-2">Attendance Report</h5>
                <div>
                    <a class="btn btn-sm {{ $type === 'student' ? 'btn-primary' : 'btn-outline-primary' }}" href="{{ route('admin.attendance-report.index', array_merge(request()->except('type'), ['type' => 'student'])) }}">Students</a>
                    <a class="btn btn-sm {{ $type === 'teacher' ? 'btn-primary' : 'btn-outline-primary' }}" href="{{ route('admin.attendance-report.index', array_merge(request()->except('type'), ['type' => 'teacher'])) }}">Teachers</a>
                </div>
            </div>

            @if ($errors->any())<div class="alert alert-danger">{{ implode(' ', $errors->all()) }}</div>@endif

            <form method="GET" action="{{ route('admin.attendance-report.index') }}">
                <input type="hidden" name="type" value="{{ $type }}">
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
                        <label>Academic Year</label>
                        <select name="academic_year_id" class="form-control">
                            <option value="">All years</option>
                            @foreach ($academicYears as $ay)
                                <option value="{{ $ay->id }}" {{ (int) ($filters['academic_year_id'] ?? 0) === $ay->id ? 'selected' : '' }}>{{ $ay->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    @if ($type === 'teacher')
                        <div class="col-12 col-md-3 mb-3">
                            <label>Teacher</label>
                            <select name="teacher_id" class="form-control">
                                <option value="">All teachers</option>
                                @foreach ($teachers as $teacher)
                                    <option value="{{ $teacher->id }}" {{ (int) ($filters['teacher_id'] ?? 0) === $teacher->id ? 'selected' : '' }}>{{ $teacher->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    @else
                        <div class="col-12 col-md-3 mb-3">
                            <label>Level</label>
                            <select name="level_id" class="form-control" onchange="this.form.section_id.options.length=1; this.form.submit();">
                                <option value="">All levels</option>
                                @foreach ($levels as $level)
                                    <option value="{{ $level->id }}" {{ (int) ($filters['level_id'] ?? 0) === $level->id ? 'selected' : '' }}>{{ $level->title }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-3 mb-3">
                            <label>Section</label>
                            <select name="section_id" class="form-control">
                                <option value="">All sections</option>
                                @foreach ($sections as $section)
                                    <option value="{{ $section->id }}" {{ (int) ($filters['section_id'] ?? 0) === $section->id ? 'selected' : '' }}>{{ $section->title }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                    <div class="col-12 mb-3">
                        <label class="custom-control custom-control-checkbox">
                            <input type="checkbox" class="custom-control-input" name="daily" value="1" {{ request('daily') ? 'checked' : '' }} onchange="this.form.submit()">
                            <span class="custom-control-label">Show daily register</span>
                        </label>
                    </div>
                </div>
                <div class="d-flex flex-wrap">
                    <button class="btn btn-primary mr-2 mb-2">Generate Report</button>
                    <a class="btn btn-success mr-2 mb-2" href="{{ route('admin.attendance-report.export', request()->query()) }}">Export CSV</a>
                    <button type="button" class="btn btn-outline-secondary mb-2" onclick="window.print()">Print</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-body">
            <h5>{{ $type === 'teacher' ? 'Teacher' : 'Student' }} Attendance Report</h5>
            @include('partials.attendance-report-table', ['report' => $report, 'type' => $type, 'showDaily' => (bool) request('daily')])
        </div>
    </div>
@endsection
