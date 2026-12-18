@extends('admin.layout.app')
@section('s-title')<li class="breadcrumb-item active">Account Ledger</li>@endsection
@section('css')<style>td,th{text-align:center !important} @media print{.page-sidebar,.page-header,.page-footer,.no-print{display:none !important}.page-container{margin:0 !important;padding:0 !important}}</style>@endsection
@section('content')
    <div class="card shadow mb-4 no-print"><div class="card-body">
        <form method="GET" class="row">
            <div class="col-12 col-md-4 mb-3"><label>Account</label>
                <select name="account_id" class="form-control" required>
                    <option value="">Select account</option>
                    @foreach ($accounts as $a)<option value="{{ $a->id }}" {{ $account && $account->id === $a->id ? 'selected' : '' }}>{{ $a->code }} · {{ $a->name }} ({{ ucfirst($a->type) }})</option>@endforeach
                </select></div>
            <div class="col-12 col-md-3 mb-3"><label>From</label>
                @include('partials.date-picker', ['id' => 'ledger-from', 'name' => 'from', 'value' => $from])</div>
            <div class="col-12 col-md-3 mb-3"><label>To</label>
                @include('partials.date-picker', ['id' => 'ledger-to', 'name' => 'to', 'value' => $to])</div>
            <div class="col-12 col-md-2 mb-3 d-flex align-items-end">
                <button class="btn btn-primary mr-2">View Ledger</button>
                <button type="button" class="btn btn-outline-secondary" onclick="window.print()">Print</button>
            </div>
        </form>
    </div></div>

    @if ($account && $ledger)
        <div class="card shadow"><div class="card-body">
            <h5>Ledger — {{ $account->code }} · {{ $account->name }} <span class="text-muted">({{ ucfirst($account->type) }}, {{ $from }} – {{ $to }})</span></h5>
            <div class="table-responsive"><table class="table table-bordered w-100">
                <tr><th>Date</th><th>Voucher</th><th>Party</th><th style="text-align:left">Narration</th><th>Debit</th><th>Credit</th><th>Balance ({{ $account->normalSide() }})</th></tr>
                <tr><td colspan="6" style="text-align:right"><strong>Opening balance</strong></td><td><strong>{{ number_format($ledger['opening'], 2) }}</strong></td></tr>
                @forelse ($ledger['rows'] as $row)
                    <tr>
                        <td>{{ $row['date'] }}</td>
                        <td><a href="{{ route('admin.accounting.vouchers.show', $row['voucher_id']) }}">{{ $row['voucher_no'] }}</a><br><small class="text-muted">{{ ucfirst($row['type']) }}</small></td>
                        <td>{{ $row['party'] ?? '—' }}</td><td style="text-align:left">{{ $row['narration'] }}</td>
                        <td>{{ $row['debit'] ? number_format($row['debit'], 2) : '' }}</td>
                        <td>{{ $row['credit'] ? number_format($row['credit'], 2) : '' }}</td>
                        <td><strong>{{ number_format($row['balance'], 2) }}</strong></td>
                    </tr>
                @empty <tr><td colspan="7" class="text-muted">No entries in this period.</td></tr> @endforelse
                <tr><th colspan="6" style="text-align:right">Closing balance</th><th>{{ number_format($ledger['closing'], 2) }}</th></tr>
            </table></div>
        </div></div>
    @endif
@endsection
