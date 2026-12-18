@extends('admin.layout.app')
@section('s-title')<li class="breadcrumb-item active">Accounting</li>@endsection
@section('css')<style>td,th{text-align:center !important}</style>@endsection
@section('content')
    <div class="d-flex justify-content-between flex-wrap mb-3">
        <h4 class="mb-2">Accounting Dashboard</h4>
        <div>
            <form method="GET" class="d-inline">
                <select name="fiscal_year" class="form-control d-inline-block" style="width:auto" onchange="this.form.submit()">
                    @foreach ($fiscalYears as $label)<option value="{{ $label }}" {{ $fy['label'] === $label ? 'selected' : '' }}>FY {{ $label }}</option>@endforeach
                </select>
            </form>
            <a class="btn btn-primary" href="{{ route('admin.accounting.vouchers.add') }}">New Voucher</a>
        </div>
    </div>
    <p class="text-muted">Fiscal year <strong>{{ $fy['label'] }}</strong> ({{ $fy['start'] }} – {{ $fy['end'] }}) · Calendar: {{ config('app.accounting_fiscal_year') === 'indian' ? 'Indian (Apr–Mar)' : 'Nepali (Shrawan start)' }} · {{ $totals['vouchers'] }} voucher(s)</p>

    <div class="row stats-row mb-3">
        @foreach ([['trending_up', 'Income', $totals['income']], ['trending_down', 'Expenses', $totals['expenses']], ['account_balance', 'Assets (movement)', $totals['assets']], ['credit_card', 'Liabilities (movement)', $totals['liabilities']]] as [$icon, $title, $v])
            <div class="col-lg-3 col-md-6 col-12 mb-3"><div class="card card-transparent stats-card h-100"><div class="card-body d-flex justify-content-between">
                <div><h5 class="card-title">Rs {{ number_format($v, 2) }}</h5><p class="stats-text">{{ $title }} (this FY)</p></div>
                <div class="stats-icon change-success"><i class="material-icons">{{ $icon }}</i></div>
            </div></div></div>
        @endforeach
    </div>

    <div class="card shadow mb-4"><div class="card-body">
        <h5>Close Fiscal Year</h5>
        <p class="text-muted">Closing transfers this year's income/expense surplus to the Accumulated Fund, carries asset/liability balances forward as next year's openings, and locks the year so no further vouchers can be posted into it.</p>
        <form method="POST" action="{{ route('admin.accounting.fiscal-years.close') }}" class="row" onsubmit="return confirm('Close this fiscal year? This cannot be undone from the UI.')">
            @csrf
            <div class="col-12 col-md-4 mb-3">
                <select name="fiscal_year" class="form-control" required>
                    @foreach ($fiscalYears as $label)<option value="{{ $label }}" {{ $fy['label'] === $label ? 'selected' : '' }}>FY {{ $label }}</option>@endforeach
                </select>
            </div>
            <div class="col-12 col-md-3 mb-3"><button class="btn btn-danger btn-block d-md-inline-block">Close Fiscal Year</button></div>
        </form>
    </div></div>

    <div class="card shadow"><div class="card-body">
        <h5>Recent Vouchers</h5>
        <div class="table-responsive"><table class="table table-bordered w-100">
            <tr><th>Voucher No</th><th>Date</th><th>Type</th><th>Party</th><th>Narration</th><th>Amount</th></tr>
            @forelse ($recentVouchers as $v)
                <tr><td><a href="{{ route('admin.accounting.vouchers.show', $v) }}">{{ $v->voucher_no }}</a></td><td>{{ $v->voucher_date->format('Y-m-d') }}</td><td>{{ ucfirst($v->type) }}</td><td>{{ $v->party->name ?? '—' }}</td><td style="text-align:left">{{ $v->narration }}</td><td>{{ number_format((float) $v->total_amount, 2) }}</td></tr>
            @empty <tr><td colspan="6" class="text-muted">No vouchers in this fiscal year yet.</td></tr> @endforelse
        </table></div>
    </div></div>
@endsection
