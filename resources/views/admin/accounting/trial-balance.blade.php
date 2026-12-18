@extends('admin.layout.app')
@section('s-title')<li class="breadcrumb-item active">Trial Balance</li>@endsection
@section('css')<style>td,th{text-align:center !important} @media print{.page-sidebar,.page-header,.page-footer,.no-print{display:none !important}.page-container{margin:0 !important;padding:0 !important}}</style>@endsection
@section('content')
    <div class="card shadow mb-4 no-print"><div class="card-body">
        <form method="GET" class="row">
            <div class="col-12 col-md-4 mb-3"><label>Fiscal Year</label>
                <select name="fiscal_year" class="form-control" onchange="this.form.submit()">
                    <option value="">All time (to date)</option>
                    @foreach ($fiscalYears as $label)<option value="{{ $label }}" {{ request('fiscal_year') === $label ? 'selected' : '' }}>FY {{ $label }}</option>@endforeach
                </select></div>
            <div class="col-12 col-md-4 mb-3"><label>As of Date</label>
                @include('partials.date-picker', ['id' => 'tb-asof', 'name' => 'as_of', 'value' => $asOf ?: ''])</div>
            <div class="col-12 col-md-4 mb-3 d-flex align-items-end">
                <button class="btn btn-primary mr-2">View Trial Balance</button>
                <button type="button" class="btn btn-outline-secondary" onclick="window.print()">Print</button>
            </div>
        </form>
    </div></div>

    <div class="card shadow"><div class="card-body">
        <h5>Trial Balance @if ($fy) <span class="text-muted">FY {{ $fy['label'] }} (to {{ $fy['end'] }})</span> @elseif ($asOf) <span class="text-muted">as of {{ $asOf }}</span> @endif</h5>
        @if (!$result['balanced'])<div class="alert alert-danger">Out of balance! Difference Rs {{ number_format(abs($result['total_debit'] - $result['total_credit']), 2) }}</div>@endif
        <div class="table-responsive"><table class="table table-bordered w-100">
            <tr><th>Code</th><th style="text-align:left">Account</th><th>Type</th><th>Debit (Rs)</th><th>Credit (Rs)</th></tr>
            @forelse ($result['rows'] as $row)
                <tr><td>{{ $row['account']->code }}</td><td style="text-align:left">{{ $row['account']->name }}</td><td>{{ ucfirst($row['account']->type) }}</td><td>{{ $row['debit'] ? number_format($row['debit'], 2) : '' }}</td><td>{{ $row['credit'] ? number_format($row['credit'], 2) : '' }}</td></tr>
            @empty <tr><td colspan="5" class="text-muted">No balances.</td></tr> @endforelse
            <tr><th colspan="3" style="text-align:right">Total</th><th>{{ number_format($result['total_debit'], 2) }}</th><th>{{ number_format($result['total_credit'], 2) }}</th></tr>
        </table></div>
    </div></div>
@endsection
