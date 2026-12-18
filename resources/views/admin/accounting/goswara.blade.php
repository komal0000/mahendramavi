@extends('admin.layout.app')
@section('s-title')<li class="breadcrumb-item active">Goswara Register</li>@endsection
@section('css')<style>td,th{text-align:center !important} @media print{.page-sidebar,.page-header,.page-footer,.no-print{display:none !important}.page-container{margin:0 !important;padding:0 !important}}</style>@endsection
@section('content')
    <div class="card shadow mb-4 no-print"><div class="card-body">
        <form method="GET" class="row">
            <div class="col-12 col-md-4 mb-3"><label>Goswara Date</label>
                @include('partials.date-picker', ['id' => 'goswara-date', 'name' => 'date', 'value' => $date])</div>
            <div class="col-12 col-md-3 mb-3 d-flex align-items-end">
                <button class="btn btn-primary mr-2">View Goswara</button>
                <button type="button" class="btn btn-outline-secondary" onclick="window.print()">Print</button>
            </div>
        </form>
    </div></div>

    <div class="card shadow"><div class="card-body">
        <h5>Daily Goswara Register <span class="text-muted">— {{ $date }} · FY {{ $goswara['fy']['label'] }} · Register No. {{ $goswara['register_no'] }}</span></h5>

        <h6 class="mt-3">A. Cash Receipts (fee payments today) — Rs {{ number_format($goswara['fee_total'], 2) }}</h6>
        <table class="table table-bordered table-sm w-100">
            <tr><th>Receipt No</th><th>Student</th><th>Method</th><th>Amount</th></tr>
            @forelse ($goswara['fee_payments'] as $r)<tr><td>{{ $r['receipt_no'] }}</td><td>{{ $r['student'] }}</td><td>{{ $r['method'] }}</td><td>{{ number_format($r['amount'], 2) }}</td></tr>
            @empty <tr><td colspan="4" class="text-muted">No fee receipts today.</td></tr> @endforelse
        </table>

        <h6 class="mt-4">B. Income Posted Through Vouchers — Rs {{ number_format($goswara['income_total'], 2) }}</h6>
        <table class="table table-bordered table-sm w-100">
            <tr><th>Voucher</th><th style="text-align:left">Income Account</th><th>Party</th><th>Amount</th></tr>
            @forelse ($goswara['income_lines'] as $r)<tr><td>{{ $r['voucher_no'] }}</td><td style="text-align:left">{{ $r['account'] }}</td><td>{{ $r['party'] ?? '—' }}</td><td>{{ number_format($r['amount'], 2) }}</td></tr>
            @empty <tr><td colspan="4" class="text-muted">No income postings today.</td></tr> @endforelse
        </table>

        <h6 class="mt-4">C. Expenses Posted Through Vouchers — Rs {{ number_format($goswara['expense_total'], 2) }}</h6>
        <table class="table table-bordered table-sm w-100">
            <tr><th>Voucher</th><th style="text-align:left">Expense Account</th><th>Party</th><th>Amount</th></tr>
            @forelse ($goswara['expense_lines'] as $r)<tr><td>{{ $r['voucher_no'] }}</td><td style="text-align:left">{{ $r['account'] }}</td><td>{{ $r['party'] ?? '—' }}</td><td>{{ number_format($r['amount'], 2) }}</td></tr>
            @empty <tr><td colspan="4" class="text-muted">No expense postings today.</td></tr> @endforelse
        </table>
        <p class="text-muted">Section A is the supporting receipt detail; when fee payments auto-post to accounts, the same money also appears in Section B — do not add A + B together.</p>
    </div></div>
@endsection
