@extends('admin.layout.app')
@section('s-title')<li class="breadcrumb-item active">Generate Fee Dues</li>@endsection
@section('content')
    <div class="card shadow"><div class="card-body">
        <h5>Generate Fee Dues</h5>
        <p class="text-muted">Creates invoices for every registered student using their grade's fee structure (tuition per its frequency + custom heads), applying each student's discount schemes. Existing invoices for the year are skipped — safe to re-run. Advance credit is applied FIFO automatically.</p>
        <form method="POST" action="{{ route('admin.billing.generate') }}">
            @csrf
            <div class="row">
                <div class="col-12 col-md-5 mb-3"><label>Academic Year</label>
                    <select name="academic_year_id" class="form-control" required>
                        @foreach ($academicYears as $ay)<option value="{{ $ay->id }}">{{ $ay->title }} ({{ $ay->start_date }} – {{ $ay->end_date }})</option>@endforeach
                    </select></div>
                <div class="col-12 col-md-4 mb-3"><label>Grade (optional)</label>
                    <select name="level_id" class="form-control"><option value="">All grades</option>
                        @foreach ($levels as $l)<option value="{{ $l->id }}">{{ $l->title }}</option>@endforeach
                    </select></div>
                <div class="col-12 col-md-3 mb-3 d-flex align-items-end"><button class="btn btn-primary btn-block d-md-inline-block">Generate Dues</button></div>
            </div>
        </form>
    </div></div>
@endsection
