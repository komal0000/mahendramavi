@extends('admin.layout.app')
@section('s-title')<li class="breadcrumb-item active">Fee Defaulters</li>@endsection
@section('css')<style>td,th{text-align:center !important} @media print{.page-sidebar,.page-header,.page-footer,.no-print{display:none !important}.page-container{margin:0 !important;padding:0 !important}}</style>@endsection
@section('content')
    <div class="card shadow mb-4 no-print"><div class="card-body">
        <form method="GET" class="row">
            <div class="col-12 col-md-5 mb-3"><label>Academic Year</label>
                <select name="academic_year_id" class="form-control" onchange="this.form.submit()">
                    @foreach ($academicYears as $ay)<option value="{{ $ay->id }}" {{ (int) $academicYearId === $ay->id ? 'selected' : '' }}>{{ $ay->title }}</option>@endforeach
                </select></div>
            <div class="col-12 col-md-7 mb-3 d-flex align-items-end">
                <a class="btn btn-success mr-2" href="{{ route('admin.billing.defaulters', ['academic_year_id' => $academicYearId, 'export' => 1]) }}">Export CSV</a>
                <button type="button" class="btn btn-outline-secondary" onclick="window.print()">Print</button>
            </div>
        </form>
    </div></div>
    <div class="card shadow"><div class="card-body">
        <h5>Fee Defaulters ({{ count($rows) }})</h5>
        <div class="table-responsive"><table class="table table-bordered w-100">
            <tr><th>#</th><th>Student</th><th>Roll</th><th>Class</th><th>Net Due</th><th>Paid</th><th>Outstanding</th><th>Oldest Due</th><th></th></tr>
            @forelse ($rows as $i => $r)
                <tr><td>{{ $i + 1 }}</td><td>{{ $r['name'] }}</td><td>{{ $r['rollno'] }}</td><td>{{ $r['class'] }}</td><td>{{ number_format($r['net'], 2) }}</td><td>{{ number_format($r['paid'], 2) }}</td><td><strong>{{ number_format($r['outstanding'], 2) }}</strong></td><td>{{ $r['oldest_due_date'] }}<br><small class="text-muted">{{ $r['oldest_title'] }}</small></td>
                <td><a class="btn btn-sm btn-primary" href="{{ route('admin.billing.ledger', ['student_id' => $r['student_id'], 'academic_year_id' => $academicYearId]) }}">Ledger</a></td></tr>
            @empty <tr><td colspan="9" class="text-muted">No defaulters. 🎉</td></tr> @endforelse
        </table></div>
    </div></div>
@endsection
