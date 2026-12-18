@extends('admin.layout.app')
@section('s-title')<li class="breadcrumb-item active">Balance Sheet</li>@endsection
@section('css')<style>td,th{text-align:center !important} @media print{.page-sidebar,.page-header,.page-footer,.no-print{display:none !important}.page-container{margin:0 !important;padding:0 !important}}</style>@endsection
@section('content')
    <div class="card shadow mb-4 no-print"><div class="card-body">
        <form method="GET" class="row">
            <div class="col-12 col-md-4 mb-3"><label>As of Date</label>
                @include('partials.date-picker', ['id' => 'bs-asof', 'name' => 'as_of', 'value' => $sheet['as_of']])</div>
            <div class="col-12 col-md-3 mb-3 d-flex align-items-end">
                <button class="btn btn-primary mr-2">View Balance Sheet</button>
                <button type="button" class="btn btn-outline-secondary" onclick="window.print()">Print</button>
            </div>
        </form>
    </div></div>

    <div class="card shadow"><div class="card-body">
        <h5>Balance Sheet <span class="text-muted">as of {{ $sheet['as_of'] }}</span></h5>
        @unless($sheet['balanced'])<div class="alert alert-danger">Balance sheet does not balance — opening balances may be incomplete. Assets Rs {{ number_format($sheet['assets_total'], 2) }} vs Liabilities + Surplus Rs {{ number_format($sheet['liabilities_total'] + $sheet['surplus'], 2) }}.</div>@endunless
        <div class="row">
            <div class="col-12 col-lg-6 mb-3">
                <h6>Assets</h6>
                <table class="table table-bordered w-100">
                    <tr><th style="text-align:left">Account</th><th>Amount (Rs)</th></tr>
                    @forelse ($sheet['assets'] as $e)<tr><td style="text-align:left">{{ $e['account']->code }} · {{ $e['account']->name }}</td><td>{{ $e['side'] === 'debit' ? number_format($e['amount'], 2) : '(' . number_format($e['amount'], 2) . ')' }}</td></tr>
                    @empty <tr><td colspan="2" class="text-muted">—</td></tr> @endforelse
                    <tr><th style="text-align:right">Total Assets</th><th>{{ number_format($sheet['assets_total'], 2) }}</th></tr>
                </table>
            </div>
            <div class="col-12 col-lg-6 mb-3">
                <h6>Liabilities &amp; Fund</h6>
                <table class="table table-bordered w-100">
                    <tr><th style="text-align:left">Account</th><th>Amount (Rs)</th></tr>
                    @forelse ($sheet['liabilities'] as $e)<tr><td style="text-align:left">{{ $e['account']->code }} · {{ $e['account']->name }}</td><td>{{ $e['side'] === 'credit' ? number_format($e['amount'], 2) : '(' . number_format($e['amount'], 2) . ')' }}</td></tr>
                    @empty <tr><td colspan="2" class="text-muted">—</td></tr> @endforelse
                    <tr><td style="text-align:left">Surplus / (Deficit) for the period</td><td>{{ number_format($sheet['surplus'], 2) }}</td></tr>
                    <tr><th style="text-align:right">Total Liabilities + Surplus</th><th>{{ number_format($sheet['liabilities_total'] + $sheet['surplus'], 2) }}</th></tr>
                </table>
            </div>
        </div>
    </div></div>
@endsection
