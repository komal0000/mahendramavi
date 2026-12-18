@extends('admin.layout.app')
@section('s-title')<li class="breadcrumb-item active">Income &amp; Expenditure</li>@endsection
@section('css')<style>td,th{text-align:center !important} @media print{.page-sidebar,.page-header,.page-footer,.no-print{display:none !important}.page-container{margin:0 !important;padding:0 !important}}</style>@endsection
@section('content')
    <div class="card shadow mb-4 no-print"><div class="card-body">
        <form method="GET" class="row">
            <div class="col-12 col-md-4 mb-3"><label>Fiscal Year</label>
                <select name="fiscal_year" class="form-control" onchange="this.form.submit()">
                    @foreach ($fiscalYears as $label)<option value="{{ $label }}" {{ $fy['label'] === $label ? 'selected' : '' }}>FY {{ $label }}</option>@endforeach
                </select></div>
            <div class="col-12 col-md-3 mb-3 d-flex align-items-end"><button type="button" class="btn btn-outline-secondary" onclick="window.print()">Print</button></div>
        </form>
    </div></div>

    <div class="card shadow"><div class="card-body">
        <h5>Income &amp; Expenditure Statement</h5>
        <p class="text-muted">FY {{ $fy['label'] }} ({{ $fy['start'] }} – {{ $fy['end'] }})</p>
        <div class="row">
            <div class="col-12 col-lg-6 mb-3">
                <h6>Income</h6>
                <table class="table table-bordered w-100">
                    <tr><th style="text-align:left">Account</th><th>Amount (Rs)</th></tr>
                    @forelse ($statement['income'] as $row)<tr><td style="text-align:left">{{ $row['code'] }} · {{ $row['name'] }}</td><td>{{ number_format($row['net'], 2) }}</td></tr>
                    @empty <tr><td colspan="2" class="text-muted">No income recorded.</td></tr> @endforelse
                    <tr><th style="text-align:right">Total Income</th><th>{{ number_format($statement['total_income'], 2) }}</th></tr>
                </table>
            </div>
            <div class="col-12 col-lg-6 mb-3">
                <h6>Expenditure</h6>
                <table class="table table-bordered w-100">
                    <tr><th style="text-align:left">Account</th><th>Amount (Rs)</th></tr>
                    @forelse ($statement['expense'] as $row)<tr><td style="text-align:left">{{ $row['code'] }} · {{ $row['name'] }}</td><td>{{ number_format($row['net'], 2) }}</td></tr>
                    @empty <tr><td colspan="2" class="text-muted">No expenses recorded.</td></tr> @endforelse
                    <tr><th style="text-align:right">Total Expenditure</th><th>{{ number_format($statement['total_expense'], 2) }}</th></tr>
                </table>
            </div>
        </div>
        <div class="alert {{ $statement['surplus'] >= 0 ? 'alert-success' : 'alert-danger' }}" style="font-size:1.1rem">
            {{ $statement['surplus'] >= 0 ? 'Surplus' : 'Deficit' }}: <strong>Rs {{ number_format(abs($statement['surplus']), 2) }}</strong>
        </div>
    </div></div>
@endsection
