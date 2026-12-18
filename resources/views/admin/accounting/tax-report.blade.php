@extends('admin.layout.app')
@section('s-title')<li class="breadcrumb-item active">VAT &amp; TDS</li>@endsection
@section('css')<style>td,th{text-align:center !important} @media print{.page-sidebar,.page-header,.page-footer,.no-print{display:none !important}.page-container{margin:0 !important;padding:0 !important}}</style>@endsection
@section('content')
    <div class="card shadow mb-4 no-print"><div class="card-body">
        <form method="GET" class="row">
            <div class="col-12 col-md-3 mb-3"><label>From</label>@include('partials.date-picker', ['id' => 'tax-from', 'name' => 'from', 'value' => $from])</div>
            <div class="col-12 col-md-3 mb-3"><label>To</label>@include('partials.date-picker', ['id' => 'tax-to', 'name' => 'to', 'value' => $to])</div>
            <div class="col-12 col-md-3 mb-3 d-flex align-items-end"><button class="btn btn-primary">View VAT / TDS</button></div>
        </form>
        <p class="text-muted mb-0">VAT is posted manually through vouchers on accounts <strong>2311 VAT Payable</strong> (output) and <strong>2312 VAT Input</strong>. TDS is credited to <strong>2321 TDS Payable</strong> on payment vouchers. Deposit both by the 25th of the following month; filing itself is done on the IRD system.</p>
    </div></div>

    <div class="row">
        <div class="col-12 col-lg-4 mb-3"><div class="card shadow h-100"><div class="card-body">
            <h5>VAT Summary</h5>
            <table class="table table-bordered w-100">
                <tr><td style="text-align:left">Output VAT (2311 credits)</td><td>{{ number_format($vat['output_vat'], 2) }}</td></tr>
                <tr><td style="text-align:left">Input VAT (2312 debits)</td><td>{{ number_format($vat['input_vat'], 2) }}</td></tr>
                <tr><th style="text-align:left">Net VAT Payable</th><th>{{ number_format($vat['net_payable'], 2) }}</th></tr>
            </table>
        </div></div></div>
        <div class="col-12 col-lg-8 mb-3"><div class="card shadow h-100"><div class="card-body">
            <h5>Sales / Purchase Books</h5>
            <div class="table-responsive"><table class="table table-bordered table-sm w-100">
                <tr><th>Voucher</th><th>Date</th><th>Type</th><th>Party</th><th>PAN/VAT</th><th>Amount</th></tr>
                @forelse ($vat['books'] as $b)
                    <tr><td>{{ $b['voucher_no'] }}</td><td>{{ $b['date'] }}</td><td>{{ ucfirst($b['type']) }}</td><td>{{ $b['party'] ?? '—' }}</td><td>{{ $b['vat_no'] ?: $b['pan_no'] ?: '—' }}</td><td>{{ number_format($b['amount'], 2) }}</td></tr>
                @empty <tr><td colspan="6" class="text-muted">No sales/purchase vouchers in this period.</td></tr> @endforelse
            </table></div>
        </div></div></div>
    </div>

    <div class="card shadow"><div class="card-body">
        <h5>TDS Register <span class="text-muted">Total deducted: Rs {{ number_format($tds['total_tds'], 2) }}</span></h5>
        <div class="table-responsive"><table class="table table-bordered w-100">
            <tr><th>Date</th><th>Voucher</th><th>Party</th><th>PAN</th><th>Gross Amount</th><th>TDS</th><th>Rate %</th></tr>
            @forelse ($tds['rows'] as $r)
                <tr><td>{{ $r['date'] }}</td><td>{{ $r['voucher_no'] }}</td><td>{{ $r['party'] ?? '—' }}</td><td>{{ $r['pan_no'] ?? '—' }}</td><td>{{ number_format($r['gross'], 2) }}</td><td><strong>{{ number_format($r['tds'], 2) }}</strong></td><td>{{ $r['rate'] }}%</td></tr>
            @empty <tr><td colspan="7" class="text-muted">No TDS deductions in this period (credit account 2321 on payment vouchers).</td></tr> @endforelse
        </table></div>
        <p class="text-muted">Common rates: general services 15% · VAT-registered services 1.5% · rent to company/firm 10% · contracts > Rs 50,000: 1.5% · transport 2.5% (1.5% if VAT-registered). Deposit by the 25th of the next month.</p>
    </div></div>
@endsection
