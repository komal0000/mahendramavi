@extends('admin.layout.app')
@section('s-title')<li class="breadcrumb-item active">Receipts &amp; Payments</li>@endsection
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
        <h5>Receipts &amp; Payments Account</h5>
        <p class="text-muted">FY {{ $fy['label'] }} ({{ $fy['start'] }} – {{ $fy['end'] }}) · Cash &amp; bank basis · Opening balance Rs {{ number_format($statement['opening'], 2) }}</p>
        <div class="row">
            <div class="col-12 col-lg-6 mb-3">
                <h6>Receipts — Rs {{ number_format($statement['total_receipts'], 2) }}</h6>
                <table class="table table-bordered table-sm w-100">
                    <tr><th>Date</th><th>Voucher</th><th style="text-align:left">Narration</th><th>Amount</th></tr>
                    @forelse ($statement['receipts'] as $r)<tr><td>{{ $r['date'] }}</td><td>{{ $r['voucher_no'] }}</td><td style="text-align:left">{{ $r['narration'] }} <small class="text-muted">({{ $r['cash_account'] }})</small></td><td>{{ number_format($r['amount'], 2) }}</td></tr>
                    @empty <tr><td colspan="4" class="text-muted">No receipts.</td></tr> @endforelse
                </table>
            </div>
            <div class="col-12 col-lg-6 mb-3">
                <h6>Payments — Rs {{ number_format($statement['total_payments'], 2) }}</h6>
                <table class="table table-bordered table-sm w-100">
                    <tr><th>Date</th><th>Voucher</th><th style="text-align:left">Narration</th><th>Amount</th></tr>
                    @forelse ($statement['payments'] as $r)<tr><td>{{ $r['date'] }}</td><td>{{ $r['voucher_no'] }}</td><td style="text-align:left">{{ $r['narration'] }} <small class="text-muted">({{ $r['cash_account'] }})</small></td><td>{{ number_format($r['amount'], 2) }}</td></tr>
                    @empty <tr><td colspan="4" class="text-muted">No payments.</td></tr> @endforelse
                </table>
            </div>
        </div>
        <div class="alert alert-info"><strong>Closing Cash/Bank Balance: Rs {{ number_format($statement['closing'], 2) }}</strong> (Opening + Receipts − Payments)</div>
    </div></div>
@endsection
